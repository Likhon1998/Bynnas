import { formatBlogDate } from '../data/blog.js';
import imgCustom from '../assets/images/blog/custom-software.jpg';
import imgIntegration from '../assets/images/blog/system-integration.jpg';
import imgCloud from '../assets/images/blog/cloud-deployment.jpg';
import imgAdoption from '../assets/images/blog/software-adoption.jpg';
import imgSecurity from '../assets/images/blog/app-security.jpg';

const imageFallback = {
    'custom-vs-off-the-shelf': imgCustom,
    'system-integration-truth': imgIntegration,
    'cloud-deployment-checklist': imgCloud,
    'software-adoption-staff': imgAdoption,
    'secure-business-apps': imgSecurity,
    'apis-that-survive': imgIntegration,
    'tech-debt-business': imgCustom,
    'choosing-software-partner': imgAdoption,
    'data-backup-reality': imgCloud,
    'role-based-access': imgSecurity,
    'go-live-playbook': imgAdoption,
    'observability-basics': imgIntegration,
};

export default function BlogCard({ post }) {
    const image = post.image || imageFallback[post.id];

    return (
        <a
            className="bcard"
            href={`#/blog/${post.id}`}
            style={{ '--bc': post.accent || '#7c3aed' }}
        >
            <div className="bcard__visual">
                {image ? (
                    <img src={image} alt={post.imageAlt || ''} loading="lazy" decoding="async" fetchpriority="low" />
                ) : (
                    <div className="bcard__visual-fallback" aria-hidden="true" />
                )}
            </div>
            <div className="bcard__body">
                <div className="bcard__meta">
                    <span className="bcard__cat">{post.category}</span>
                    {post.date && <time dateTime={post.date}>{formatBlogDate(post.date)}</time>}
                </div>
                <h3 className="bcard__title">{post.title}</h3>
                <p className="bcard__excerpt">{post.excerpt}</p>
                <span className="bcard__more">
                    Read article
                    <svg viewBox="0 0 16 16" width="12" height="12" aria-hidden="true">
                        <path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" strokeLinejoin="round" />
                    </svg>
                </span>
            </div>
        </a>
    );
}
