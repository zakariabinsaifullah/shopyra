import { useMenu } from '../hooks/use-menu';
import { useAbout } from '../hooks/use-about';

const FooterNav = ( { label, items } ) => (
	<nav aria-label={ label } className="site-footer__nav">
		<strong className="site-footer__nav-title">{ label }</strong>
		{ items.map( ( item ) => (
			<a
				key={ item.id }
				href={ item.url }
				target={ item.target !== '_self' ? item.target : undefined }
				rel={ item.target !== '_self' ? 'noopener noreferrer' : undefined }
				className="site-footer__link"
			>
				{ item.title }
			</a>
		) ) }
	</nav>
);

const DEFAULT_TAGLINE = 'Helping Shopify merchants build faster, more beautiful, higher-converting stores.';

const Footer = ( { homeUrl = '/', blogUrl = '/blog', restUrl, siteTitle = 'shopyra', siteTagline } ) => {
	const year = new Date().getFullYear();

	const appsFallback = [
		{ id: 'slidify', title: 'Slidify — Sliders', url: 'https://apps.shopify.com/slidify-sliders', target: '_blank' },
		{ id: 'all-apps', title: 'All apps', url: `${ homeUrl }#apps`, target: '_self' },
	];
	const companyFallback = [
		{ id: 'why', title: 'Why Shopyra', url: `${ homeUrl }#why`, target: '_self' },
		{ id: 'blog', title: 'Blog', url: blogUrl, target: '_self' },
		{ id: 'faq', title: 'FAQ', url: `${ homeUrl }#faq`, target: '_self' },
	];
	const supportFallback = [
		{ id: 'email', title: 'hello@shopyra.io', url: 'mailto:hello@shopyra.io', target: '_self' },
		{ id: 'help', title: 'Help center', url: 'https://apps.shopify.com/slidify-sliders', target: '_blank' },
	];

	const appsItems = useMenu( restUrl, 'footer-apps', appsFallback );
	const companyItems = useMenu( restUrl, 'footer-company', companyFallback );
	const supportItems = useMenu( restUrl, 'footer-support', supportFallback );
	const about = useAbout( restUrl, siteTagline || DEFAULT_TAGLINE );

	return (
		<footer className="site-footer">
			<div className="site-footer__inner">
				<div className="site-footer__top">
					<div className="site-footer__brand">
						<p className="site-footer__logo">
							{ siteTitle }
							<span className="site-footer__logo-dot">.</span>
							<span className="site-footer__logo-tld">io</span>
						</p>
						<p className="site-footer__tagline">
							{ about }
						</p>
					</div>

					<FooterNav label="Apps" items={ appsItems } />
					<FooterNav label="Company" items={ companyItems } />
					<FooterNav label="Support" items={ supportItems } />
				</div>

				<p className="site-footer__copyright">
					© { year } Shopyra. All rights reserved. Not affiliated with Shopify Inc.
				</p>
			</div>
		</footer>
	);
};

export default Footer;
