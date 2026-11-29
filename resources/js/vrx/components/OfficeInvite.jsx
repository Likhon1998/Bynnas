import { useSiteData } from '../site/SiteContext.jsx';
import imgOffice from '../assets/images/about/open-office.jpg';
import imgCollab from '../assets/images/about/team-collab.jpg';
import imgDesk from '../assets/images/about/office-desk.jpg';
import imgStandup from '../assets/images/about/standup.jpg';
import imgReview from '../assets/images/about/code-review.jpg';
import imgWorkshop from '../assets/images/about/workshop.jpg';

export default function OfficeInvite() {
    const site = useSiteData();
    const contact = site.contact || {};
    const email = contact.email || 'bynnasit@gmail.com';
    const phone = contact.phone || '01781165054';
    const tel = `tel:${String(phone).replace(/^0/, '+880')}`;

    return (
        <section id="contact" className="office-invite" aria-labelledby="office-invite-title">
            <div className="office-invite__frame">
                <div className="office-invite__mosaic" aria-hidden="true">
                    <div className="office-invite__cell office-invite__cell--photo">
                        <img src={imgOffice} alt="" loading="lazy" decoding="async" fetchpriority="low" />
                    </div>
                    <div className="office-invite__cell office-invite__cell--pattern office-invite__cell--rings" />
                    <div className="office-invite__cell office-invite__cell--photo">
                        <img src={imgCollab} alt="" loading="lazy" decoding="async" fetchpriority="low" />
                    </div>
                    <div className="office-invite__cell office-invite__cell--pattern office-invite__cell--grid" />
                    <div className="office-invite__cell office-invite__cell--photo office-invite__cell--wide">
                        <img src={imgDesk} alt="" loading="lazy" decoding="async" fetchpriority="low" />
                    </div>
                    <div className="office-invite__cell office-invite__cell--pattern office-invite__cell--bars" />
                    <div className="office-invite__cell office-invite__cell--photo">
                        <img src={imgStandup} alt="" loading="lazy" decoding="async" fetchpriority="low" />
                    </div>
                    <div className="office-invite__cell office-invite__cell--pattern office-invite__cell--dots" />
                    <div className="office-invite__cell office-invite__cell--photo">
                        <img src={imgReview} alt="" loading="lazy" decoding="async" fetchpriority="low" />
                    </div>
                    <div className="office-invite__cell office-invite__cell--photo">
                        <img src={imgWorkshop} alt="" loading="lazy" decoding="async" fetchpriority="low" />
                    </div>
                    <div className="office-invite__cell office-invite__cell--pattern office-invite__cell--wave" />
                </div>

                <div className="office-invite__core">
                    <p className="office-invite__kicker">Floor · desks · live builds</p>
                    <h2 id="office-invite-title" className="office-invite__title">
                        <span className="office-invite__line office-invite__line--ink">Bring the problem</span>
                        <span className="office-invite__line office-invite__line--blue">to our floor.</span>
                        <span className="office-invite__line office-invite__line--warm">Leave with a plan.</span>
                    </h2>
                    <p className="office-invite__lead">
                        Pull up a chair. We open the boards, walk your counters and clinics, and map what should ship first — no slide theatre.
                    </p>
                    <div className="office-invite__actions">
                        <a className="office-invite__cta" href={`mailto:${email}?subject=Demo%20request`}>
                            Contact for demo
                        </a>
                        <a className="office-invite__ghost" href={tel}>
                            Call {phone}
                        </a>
                    </div>
                </div>
            </div>
        </section>
    );
}
