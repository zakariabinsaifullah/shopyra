import { useEffect, useState } from 'react';

export const useAbout = ( restUrl, fallback ) => {
	const [ about, setAbout ] = useState( fallback );

	useEffect( () => {
		if ( ! restUrl ) {
			return;
		}

		let cancelled = false;

		fetch( `${ restUrl }shopyra/v1/about` )
			.then( ( response ) => response.json() )
			.then( ( data ) => {
				if ( ! cancelled && data && data.about ) {
					setAbout( data.about );
				}
			} )
			.catch( () => {} );

		return () => {
			cancelled = true;
		};
	}, [ restUrl ] );

	return about;
};
