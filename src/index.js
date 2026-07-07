import { createRoot } from 'react-dom/client';

import './style.scss';
import './editor.scss';

import Header from './components/header';
import Footer from './components/footer';

const RootContent = ( props ) => {
    return (
        <>
            <Header homeUrl={ props.homeUrl } restUrl={ props.restUrl } siteTitle={ props.siteTitle } />
            <Footer
                homeUrl={ props.homeUrl }
                blogUrl={ props.blogUrl }
                restUrl={ props.restUrl }
                siteTitle={ props.siteTitle }
                siteTagline={ props.siteTagline }
            />
        </>
    )
}

const rootElement = document.getElementById( 'shopyra' );

if ( rootElement ) {
    const { homeUrl, blogUrl, restUrl, siteTitle, siteTagline } = rootElement.dataset;

    createRoot( rootElement ).render(
        <RootContent
            homeUrl={ homeUrl }
            blogUrl={ blogUrl }
            restUrl={ restUrl }
            siteTitle={ siteTitle }
            siteTagline={ siteTagline }
        />
    );
}

