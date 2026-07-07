import { useMenu } from '../hooks/use-menu';

const FALLBACK_ITEMS = [
	{ id: 'apps', title: 'Apps', url: '#apps', target: '_self' },
	{ id: 'why', title: 'Why Shopyra', url: '#why', target: '_self' },
	{ id: 'blog', title: 'Blog', url: '#blog', target: '_self' },
	{ id: 'faq', title: 'FAQ', url: '#faq', target: '_self' },
	{ id: 'cta', title: 'Explore apps', url: '#apps', target: '_self' },
];

const Header = ( { homeUrl = '/', restUrl, siteTitle = 'shopyra' } ) => {
	const items = useMenu( restUrl, 'primary', FALLBACK_ITEMS );

	return (
		<header className="site-header">
			<div className="site-header__inner">
				<a href={ homeUrl } aria-label={ siteTitle } className="site-header__logo">
					{ siteTitle }
					<span className="site-header__logo-dot">.</span>
					<span className="site-header__logo-tld">io</span>
				</a>

				<nav aria-label="Main" className="site-header__nav">
					{ items.map( ( item, index ) => {
						const isCta = index === items.length - 1;

						return (
							<a
								key={ item.id }
								href={ item.url }
								target={ item.target !== '_self' ? item.target : undefined }
								rel={ item.target !== '_self' ? 'noopener noreferrer' : undefined }
								className={ isCta ? 'site-header__cta' : 'site-header__link' }
							>
								{ item.title }
							</a>
						);
					} ) }
				</nav>
			</div>
		</header>
	);
};

export default Header;
