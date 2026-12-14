import { tag } from '../../data';

/** A wildcard tag, shown as code. */
function Wildcard( { name } ) {
	return <code className="bm-tag">{ tag( name ) }</code>;
}

export default Wildcard;
