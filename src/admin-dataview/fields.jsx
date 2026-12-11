/**
 * WordPress Dependencies
 */
import { __, sprintf } from '@wordpress/i18n';

/**
 * Internal Dependencies
 */
import './style.scss';

function SocialPackages({ item }) {
	const packages = item.socialPackages || [];
	if (packages.length === 0) {
		return '—';
	}

	return (
		<ul className="prc-social-builder-dataview__packages">
			{packages.map((pkg) => (
				<li key={pkg.id}>
					<a href={pkg.edit_url}>
						{sprintf(
							/* translators: 1: social package title, 2: post status label */
							__('%1$s (%2$s)', 'prc-social-builder'),
							pkg.title,
							pkg.status
						)}
					</a>
				</li>
			))}
		</ul>
	);
}

export default {
	socialPackages: {
		getValue: ({ item }) =>
			(item.socialPackages || []).map((pkg) => pkg.title),
		render: SocialPackages,
	},
};
