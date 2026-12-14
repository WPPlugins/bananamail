<?php
namespace BananaBlocks\BananaMail\Engine;
use BananaBlocks\BananaMail\CPT\Bmail_CPT;

defined( 'ABSPATH' ) || exit;

class EmailEngine{
    private static $instance = null ;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /** Rendered emails waiting for wp_mail(): marker id => [ purpose, post_id, data, user ]. */
    private static $pending = [];

    /** Set while core sends note-mention emails (no core filter exists for them). */
    private $note_comment = null;

    const SUBJECT_TOKEN = '[[bananamail-email-subject]]';

    public function __construct(){
        // Purposes carry translated labels, so read them on init (not at plugin load).
        add_action( 'init', [ $this, 'register_hooks' ], 1 );

        // Note mentions (WP 7.1+): core sends them from rest_insert_comment at priority 10.
        add_action( 'rest_insert_comment', [ $this, 'note_context_start' ], 9, 1 );
        add_action( 'rest_insert_comment', [ $this, 'note_context_end' ], 11, 0 );
        add_filter( 'wp_mail', [ $this, 'maybe_render_note_mention' ], 50 );

        // Last step for every BananaMail email: HTML header and subject.
        add_filter( 'wp_mail', [ $this, 'finalise_mail' ], 999 );
    }

    public function register_hooks(){
        foreach ( PurposeRegistry::get_all() as $key => $purpose ) {
            $style = $purpose['style'] ?? 'array';
            if ( empty( $purpose['hook'] ) || ! in_array( $style, [ 'array', 'text' ], true ) ) {
                continue;
            }
            add_filter(
                $purpose['hook'],
                function ( ...$args ) use ( $key, $style ) {
                    return 'array' === $style
                        ? $this->handle_array_email( $key, $args )
                        : $this->handle_text_email( $key, $args );
                },
                110,
                max( 1, (int) ( $purpose['args'] ?? 1 ) )
            );
        }
    }

    /** 'array' style: the filter passes the whole email; $args[0] is the email array. */
    public function handle_array_email( $key, $args ){
        $email   = $args[0];
        $purpose = PurposeRegistry::get( $key );
        $field   = $purpose['message_key'] ?? 'message';
        if ( ! is_array( $email ) ) {
            return $email;
        }
        $original = isset( $purpose['content'] ) ? call_user_func( $purpose['content'], $args ) : ( $email[ $field ] ?? '' );
        $html = $this->render_for_purpose( $key, $args, $original, $email['headers'] ?? '' );
        if ( null === $html ) {
            return $email;
        }
        $email[ $field ]  = $html;
        $email['headers'] = self::html_headers( $email['headers'] ?? '' );
        return $email;
    }

    /** 'text' style: the filter passes only the body; $args[0] is the text. */
    public function handle_text_email( $key, $args ){
        $purpose  = PurposeRegistry::get( $key );
        $original = isset( $purpose['content'] ) ? call_user_func( $purpose['content'], $args ) : $args[0];
        $html = $this->render_for_purpose( $key, $args, $original, '' );
        return null === $html ? $args[0] : $html;
    }

    /**
     * Render a purpose's template for one email, or return null to leave the email alone
     * (no published template for the purpose, or the purpose's data says skip).
     * The result carries a marker so finalise_mail() can set the HTML header and subject
     * when wp_mail() sends it. Integrations call this from their own hooks.
     */
    public function render_for_purpose( $key, $args, $original_message, $original_headers = '', $collected = null ){
        $purpose = PurposeRegistry::get( $key );
        $post    = $purpose ? Bmail_CPT::get_template_post_by_purpose( $key ) : null;
        if ( ! $post ) {
            return null;
        }
        if ( null === $collected ) {
            $collected = ! empty( $purpose['data'] ) ? call_user_func( $purpose['data'], $args ) : [ 'data' => [], 'user' => null ];
        }
        if ( ! $collected ) {
            return null;
        }

        $data = $collected['data'];
        $data['email_subject'] = self::SUBJECT_TOKEN; // Filled in by finalise_mail(), once the subject is final.
        $data['email_content'] = self::original_content_html( $original_message, $original_headers );

        $html = self::render( $post->post_content, $data, $key, $collected['user'] ?? null );

        $id = wp_generate_password( 12, false );
        self::$pending[ $id ] = [ $key, $post->ID, $data, $collected['user'] ?? null ];
        $html = '<!--bananamail:' . $id . '-->' . $html;

        if ( ! empty( $purpose['message_sprintf'] ) ) {
            $html = str_replace( '%', '%%', $html );
        }
        return $html;
    }

    /** wp_mail filter: give BananaMail emails their HTML header and template subject. */
    public function finalise_mail( $atts ){
        $message = $atts['message'] ?? '';
        if ( ! is_string( $message ) || ! preg_match( '/<!--bananamail:([A-Za-z0-9]+)-->/', $message, $m ) || ! isset( self::$pending[ $m[1] ] ) ) {
            return $atts;
        }
        list( $key, $post_id, $data, $user ) = self::$pending[ $m[1] ];
        $subject = (string) ( $atts['subject'] ?? '' );

        $message = str_replace( $m[0], '', $message );
        $atts['message'] = str_replace( self::SUBJECT_TOKEN, esc_html( $subject ), $message );
        $atts['headers'] = self::html_headers( $atts['headers'] ?? '' );

        $data['email_subject'] = $subject;
        $custom = self::render_subject( $post_id, $data, $key, $user );
        if ( '' !== $custom ) {
            $atts['subject'] = $custom;
        }
        return $atts;
    }

    public function note_context_start( $comment ){
        $this->note_comment = ( $comment && 'note' === $comment->comment_type ) ? $comment : null;
    }

    public function note_context_end(){
        $this->note_comment = null;
    }

    /** wp_mail filter: while core sends note mentions, render them with the note_mention template. */
    public function maybe_render_note_mention( $atts ){
        if ( ! $this->note_comment || ! PurposeRegistry::get( 'note_mention' ) ) {
            return $atts;
        }
        $to   = is_array( $atts['to'] ) ? reset( $atts['to'] ) : $atts['to'];
        $user = get_user_by( 'email', $to );
        if ( ! $user ) {
            return $atts;
        }
        $data = array_merge( CoreEmails::user_data( $user ), CoreEmails::comment_data( $this->note_comment ) );
        $html = $this->render_for_purpose( 'note_mention', [ $atts ], $atts['message'], $atts['headers'] ?? '', [ 'data' => $data, 'user' => $user ] );
        if ( null !== $html ) {
            $atts['message'] = $html;
        }
        return $atts;
    }

    /** The template's HTML with wildcards filled in. */
    public static function render( $content, $data, $purpose, $user = null ){
        $content = self::remove_comments( self::normalise_content( $content ) );
        return self::insert_placeholder( trim( $content ), $data, $purpose, $user );
    }

    /** The template's subject (plain text) with wildcards filled in, or '' if none is set. */
    public static function render_subject( $post_id, $data, $purpose, $user = null ){
        $subject = (string) get_post_meta( $post_id, Bmail_CPT::SUBJECT_META, true );
        if ( '' === trim( $subject ) ) {
            return '';
        }
        $subject = self::insert_placeholder( $subject, $data, $purpose, $user, 'text' );
        return trim( preg_replace( '/\s+/', ' ', $subject ) );
    }

    /** WordPress's own message as HTML, for {{email_content}}. */
    public static function original_content_html( $message, $headers ){
        $message = (string) $message;
        $header_text = is_array( $headers ) ? implode( "\n", $headers ) : (string) $headers;
        if ( preg_match( '#content-type:\s*text/html#i', $header_text ) ) {
            return wp_kses_post( $message );
        }
        // Core wraps some links in <...>; unwrap them before escaping.
        $message = preg_replace( '#<((?:https?|mailto):[^>\s]+)>#i', '$1', $message );
        return nl2br( make_clickable( esc_html( trim( $message ) ) ) );
    }

    /** Headers with the content type set to HTML, keeping any other headers. */
    public static function html_headers( $headers ){
        if ( ! is_array( $headers ) ) {
            $headers = '' === trim( (string) $headers ) ? [] : preg_split( '/\r?\n/', trim( $headers ) );
        }
        $headers = array_filter( $headers, function ( $line ) {
            return ! preg_match( '/^\s*content-type\s*:/i', $line );
        } );
        $headers[] = 'Content-Type: text/html; charset=UTF-8';
        return array_values( $headers );
    }

    /**
     * Every wildcard the editor offers: common ones for all emails, plus per purpose.
     * Shape: [ 'common' => [ key => def ], 'purposes' => [ purpose => [ key => def ] ] ].
     */
    public static function get_wildcards(){
        $groups = PurposeRegistry::wildcard_groups();
        $common = ( $groups['site'] ?? [] ) + ( $groups['email'] ?? [] );
        $purposes = [];
        foreach ( array_keys( PurposeRegistry::get_all() ) as $key ) {
            $purposes[ $key ] = array_diff_key( PurposeRegistry::wildcards_for( $key ), $common );
        }
        return apply_filters( 'bananamail_wildcards', [ 'common' => $common, 'purposes' => $purposes ] );
    }

    /**
     * Replace {{key}} tags in a template.
     *
     * Site-wide values are the defaults; $data (the email's own values) overrides them,
     * then filters can change anything: bananamail_placeholders (all emails) and
     * bananamail_placeholders_{purpose}. Both receive ($data, $purpose, $user).
     *
     * $mode 'html': a tag may contain formatting, e.g. {{<strong>user</strong>_name}}: the HTML
     * is ignored to find the key and moved around the value, so the email stays valid HTML.
     * Values are escaped by wildcard type. $mode 'text' (subjects): plain values, no HTML.
     * Unknown keys become an empty string.
     */
    public static function insert_placeholder($template , $data=[], $purpose = '', $user = null, $mode = 'html'){
        $defaults = [
            'site_name'          => get_bloginfo( 'name' ),
            'site_url'           => home_url(),
            'admin_email'        => get_bloginfo( 'admin_email' ),
            'date'               => date_i18n( get_option( 'date_format' ) ),
            'admin_url'          => admin_url(),
            'login_url'          => wp_login_url(),
            'privacy_policy_url' => get_privacy_policy_url(),
        ];
        $data = wp_parse_args( $data, $defaults );
        $data = apply_filters( 'bananamail_placeholders', $data, $purpose, $user );
        if ( $purpose ) {
            $data = apply_filters( "bananamail_placeholders_{$purpose}", $data, $purpose, $user );
        }

        $types = [];
        foreach ( PurposeRegistry::wildcards_for( $purpose ) as $key => $def ) {
            $types[ $key ] = $def['type'];
        }

        return preg_replace_callback(
            '/{{((?:(?!{{|}}).)*?)}}/s',
            function ( $matches ) use ( $data, $types, $mode ) {
                if ( 'text' === $mode ) {
                    return self::replace_text_tag( $matches[0], $matches[1], $data );
                }
                return self::replace_tag( $matches[0], $matches[1], $data, $types );
            },
            $template
        );
    }

    /** Subject lines: plain text value, any HTML stripped. */
    public static function replace_text_tag( $whole, $inner, $data ){
        $key = trim( $inner );
        if ( ! preg_match( '/^[A-Za-z0-9_\-]+$/', $key ) ) {
            return $whole;
        }
        if ( ! isset( $data[ $key ] ) || ! is_scalar( $data[ $key ] ) ) {
            return '';
        }
        return wp_strip_all_tags( html_entity_decode( (string) $data[ $key ], ENT_QUOTES, 'UTF-8' ) );
    }

    /**
     * Replace one tag. $inner is the text between the braces, possibly with HTML tags.
     */
    public static function replace_tag( $whole, $inner, $data, $types = [] ){
        $key = trim( html_entity_decode( wp_strip_all_tags( $inner ), ENT_QUOTES, 'UTF-8' ) );
        if ( ! preg_match( '/^[A-Za-z0-9_\-]+$/', $key ) ) {
            return $whole; // Not a wildcard, e.g. literal "{{ }}" text.
        }

        $value = '';
        if ( isset( $data[ $key ] ) && is_scalar( $data[ $key ] ) ) {
            $value = self::escape_placeholder( $key, $data[ $key ], $types[ $key ] ?? '' );
        }

        if ( false === strpos( $inner, '<' ) ) {
            return $value;
        }
        return self::rewrap( $inner, $value );
    }

    /**
     * Move the HTML tags found inside a wildcard around its value, keeping the markup balanced:
     * - a pair opened and closed inside the tag wraps the whole value;
     * - a closing tag whose opener is before the wildcard goes before the value;
     * - an opening tag closed after the wildcard goes after the value.
     */
    public static function rewrap( $inner, $value ){
        preg_match_all( '#<(/?)([a-zA-Z][a-zA-Z0-9]*)[^>]*?(/?)>#', $inner, $found, PREG_SET_ORDER );

        $before = '';   // Closers of tags opened before the wildcard.
        $stack  = [];   // Openers not yet closed: [ name, html ].
        $pairs  = [];   // Opener html of pairs closed inside, in order.
        $void   = [ 'br', 'hr', 'img', 'wbr', 'input', 'meta', 'link' ];

        foreach ( $found as $tag ) {
            $html = $tag[0];
            $name = strtolower( $tag[2] );
            if ( '/' === $tag[3] || in_array( $name, $void, true ) ) {
                continue; // Self-closing tags inside a wildcard are dropped.
            }
            if ( '/' !== $tag[1] ) {
                $stack[] = [ $name, $html ];
                continue;
            }
            $top = end( $stack );
            if ( $top && $top[0] === $name ) {
                array_pop( $stack );
                $pairs[] = [ $name, $top[1] ];
            } else {
                $before .= $html;
            }
        }

        $open = '';
        $close = '';
        // Pairs close in reverse of when they were found; open outer pairs first.
        foreach ( array_reverse( $pairs ) as $pair ) {
            $open  .= $pair[1];
            $close  = '</' . $pair[0] . '>' . $close;
        }
        $after = '';
        foreach ( $stack as $opened ) {
            $after .= $opened[1];
        }
        return $before . $open . $value . $close . $after;
    }

    public static function escape_placeholder( $key, $value, $type = '' ){
        $value = (string) $value;
        if ( 'html' === $type ) {
            return wp_kses_post( $value );
        }
        if ( 'url' === $type || ( '' === $type && preg_match( '/_(url|link)$/', $key ) ) ) {
            return esc_url( $value );
        }
        return esc_html( $value );
    }

    public static function normalise_content($content){
        $pattern = '/css-text:/i';
        $replacement = '';
        $result = preg_replace( $pattern, $replacement, $content );
        return $result;
    }

    public static function remove_comments($content){
        return preg_replace( '/<!--.*?-->/s', '', $content );
    }

}
