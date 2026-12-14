import { __ } from '@wordpress/i18n';
import { useEffect, useState } from '@wordpress/element';
import articles from '../components/help/articles';

/** Sidebar headings in order, each with its articles. */
const sections = articles.reduce( ( list, article ) => {
	const last = list[ list.length - 1 ];
	if ( last && last.title === article.section ) {
		last.items.push( article );
	} else {
		list.push( { title: article.section, items: [ article ] } );
	}
	return list;
}, [] );

/** The article nearest the top of the window, to highlight it in the contents. */
function useActiveArticle() {
	const [ active, setActive ] = useState( articles[ 0 ].id );
	useEffect( () => {
		const onScroll = () => {
			let current = articles[ 0 ].id;
			articles.forEach( ( { id } ) => {
				const el = document.getElementById( `bm-help-${ id }` );
				if ( el && el.getBoundingClientRect().top < 140 ) {
					current = id;
				}
			} );
			setActive( current );
		};
		onScroll();
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		return () => window.removeEventListener( 'scroll', onScroll );
	}, [] );
	return [ active, setActive ];
}

function Help() {
	const [ active, setActive ] = useActiveArticle();

	const go = ( event, id ) => {
		event.preventDefault();
		const el = document.getElementById( `bm-help-${ id }` );
		if ( el ) {
			el.scrollIntoView( { behavior: 'smooth', block: 'start' } );
			setActive( id );
		}
	};

	return (
		<div className="bm-page bm-help">
			<aside className="bm-help__toc">
				<div className="bm-help__toc-inner">
					<h2>{ __( 'Help', 'bananamail' ) }</h2>
					{ sections.map( ( section ) => (
						<div key={ section.title } className="bm-help__toc-section">
							<p>{ section.title }</p>
							<ul>
								{ section.items.map( ( article ) => (
									<li key={ article.id } className={ active === article.id ? 'is-active' : '' }>
										<a href={ `#bm-help-${ article.id }` } onClick={ ( e ) => go( e, article.id ) }>
											{ article.title }
										</a>
									</li>
								) ) }
							</ul>
						</div>
					) ) }
				</div>
			</aside>
			<div className="bm-help__articles">
				{ articles.map( ( article ) => (
					<article key={ article.id } id={ `bm-help-${ article.id }` } className="bm-article">
						<p className="bm-article__section">{ article.section }</p>
						<h2>{ article.title }</h2>
						{ article.body() }
					</article>
				) ) }
			</div>
		</div>
	);
}

export default Help;
