import { useEffect, useState } from 'react';

export const useMenu = ( restUrl, location, fallbackItems ) => {
	const [ items, setItems ] = useState( fallbackItems );

	useEffect( () => {
		if ( ! restUrl || ! location ) {
			return;
		}

		let cancelled = false;

		fetch( `${ restUrl }shopyra/v1/menu/${ location }` )
			.then( ( response ) => response.json() )
			.then( ( data ) => {
				if ( ! cancelled && Array.isArray( data ) && data.length ) {
					setItems( data );
				}
			} )
			.catch( () => {} );

		return () => {
			cancelled = true;
		};
	}, [ restUrl, location ] );

	return items;
};
