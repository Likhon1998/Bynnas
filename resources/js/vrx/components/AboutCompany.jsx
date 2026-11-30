import { useState } from 'react';
import { useSiteData } from '../site/SiteContext.jsx';
import poster from '../assets/images/about/team-collab.jpg';
import teamCollab from '../assets/images/about/team-collab.jpg';
import devPair from '../assets/images/about/dev-pair.jpg';
import officeDesk from '../assets/images/about/office-desk.jpg';
import standup from '../assets/images/about/standup.jpg';
import laptopWork from '../assets/images/about/laptop-work.jpg';
import meetingBoard from '../assets/images/about/meeting-board.jpg';
import codeReview from '../assets/images/about/code-review.jpg';
import teamSmile from '../assets/images/about/team-smile.jpg';
import workshop from '../assets/images/about/workshop.jpg';
import focusDev from '../assets/images/about/focus-dev.jpg';
import handshake from '../assets/images/about/handshake.jpg';
import openOffice from '../assets/images/about/open-office.jpg';

const railLeft = [
    { src: standup, tone: 'tall' },
    { src: laptopWork, tone: 'wide' },
    { src: meetingBoard, tone: 'tall' },
    { src: codeReview, tone: 'wide' },
    { src: focusDev, tone: 'tall' },
    { src: workshop, tone: 'wide' },
];

const railRight = [
    { src: teamCollab, tone: 'wide' },
    { src: openOffice, tone: 'tall' },
    { src: handshake, tone: 'wide' },
    { src: teamSmile, tone: 'tall' },
    { src: officeDesk, tone: 'wide' },
    { src: devPair, tone: 'tall' },
];

const stats = [
    {
        value: '6',
        label: 'Live products across healthcare, commerce, sales, audit, and hospitality',
    },
    {
        value: '120+',
        label: 'Systems deployed for hospitals, retailers, auditors, and restaurants',
    },
    {
        value: '98%',
        label: 'Measured platform uptime across live client environments',
    },
];

function Rail({ images, direction }) {
    const loop = [...images, ...images];
    return (
        <div className={`about-story__rail about-story__rail--${direction}`} aria-hidden="true">
            <div className="about-story__rail-track">
                {loop.map((item, index) => (
                    <figure
                        key={`${direction}-${index}`}
                        className={`about-story__shot about-story__shot--${item.tone}`}
                    >
                        <img
                            src={item.src}
                            alt=""
                            width="640"
                            height="800"
                            loading={index < 2 ? 'eager' : 'lazy'}
                            decoding="async"
                            fetchpriority="low"
                        />
                    </figure>
                ))}
            </div>
        </div>
    );
}

export default function AboutCompany() {
    const site = useSiteData();
    const brand = site.brand || {};
    const [playing, setPlaying] = useState(false);

    const headline = brand.story_title
        || 'We design, deliver, and support software that keeps operations running.';
    const lead = brand.story_lead
        || 'Bynnas partners with growing organizations to build production systems around real workflows — then remains accountable after go-live.';

    return (
        <section id="about" className="about-story" aria-labelledby="about-story-title">
            <div className="about-story__container">
                <div className="about-story__left">
                    <div className="about-story__text">
                        <h2 id="about-story-title">{headline}</h2>
                        <p>{lead}</p>
                        <a className="about-story__cta" href="#what-we-do">
                            Learn more about us
                            <svg viewBox="0 0 20 20" width="20" height="20" aria-hidden="true">
                                <path d="M4.17 10h11.66M10.83 5l5 5-5 5" fill="none" stroke="currentColor" strokeWidth="1.67" strokeLinecap="round" strokeLinejoin="round" />
                            </svg>
                        </a>
                    </div>

                    <div className="about-story__video">
                        {!playing ? (
                            <button
                                type="button"
                                className="about-story__play"
                                aria-label="Play introduction"
                                onClick={() => setPlaying(true)}
                            >
                                <img
                                    src={poster}
                                    alt=""
                                    width="1100"
                                    height="720"
                                    loading="eager"
                                    decoding="async"
                                    fetchpriority="high"
                                />
                                <span className="about-story__play-btn" aria-hidden="true">
                                    <svg viewBox="0 0 80 80" width="72" height="72">
                                        <circle cx="40" cy="40" r="40" />
                                        <path d="M27 25l27 15-27 15z" />
                                    </svg>
                                </span>
                            </button>
                        ) : (
                            <div className="about-story__player">
                                <img
                                    src={poster}
                                    alt=""
                                    width="1100"
                                    height="720"
                                    loading="eager"
                                    decoding="async"
                                    fetchpriority="low"
                                />
                                <div className="about-story__player-copy">
                                    <p>We build operational platforms around how teams work — then train, deploy, and support them in production.</p>
                                    <button type="button" onClick={() => setPlaying(false)}>Close</button>
                                </div>
                            </div>
                        )}
                    </div>

                    <div className="about-story__stats">
                        {stats.map((item) => (
                            <div key={item.value} className="about-story__stat">
                                <strong>{item.value}</strong>
                                <span>{item.label}</span>
                            </div>
                        ))}
                    </div>
                </div>

                <div className="about-story__rails" aria-hidden="true">
                    <Rail images={railLeft} direction="up" />
                    <Rail images={railRight} direction="down" />
                </div>
            </div>
        </section>
    );
}
