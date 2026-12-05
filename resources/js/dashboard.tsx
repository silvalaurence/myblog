import { StrictMode, useState } from 'react';
import { createRoot } from 'react-dom/client';
import {
    ArrowDown, ArrowLeft, ArrowRight, BookOpen, House, PenLine, Send, Settings, UserRound,
} from 'lucide-react';

type FeedPost = {
    id: number;
    author: string;
    description: string;
    date: string | null;
    createdAt: string | null;
    url: string;
};

type DashboardData = {
    user: { name: string; memberSince: string | null };
    stats: { total: number; mine: number };
    posts: FeedPost[];
    onlyMine: boolean;
    previousPage: string | null;
    nextPage: string | null;
    allUrl: string;
    mineUrl: string;
    postsUrl: string;
    profileUrl: string;
    storeUrl: string;
    csrfToken: string;
    draft: string;
    error: string;
};

const focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-700';
const quietLink = `inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium text-[#514a5b] transition-colors hover:bg-violet-50 hover:text-violet-800 ${focus}`;

function Initial({ name }: { name: string }) {
    return (
        <span aria-hidden="true" className="grid size-9 shrink-0 place-items-center rounded-full bg-[#eee8f9] text-sm font-semibold text-violet-800">
            {Array.from(name.trim())[0]?.toLocaleUpperCase() || '?'}
        </span>
    );
}

function Composer({ data }: { data: DashboardData }) {
    const [draft, setDraft] = useState(typeof data.draft === 'string' ? data.draft : '');

    return (
        <form method="post" action={data.storeUrl} aria-label="Write a post" className="overflow-hidden rounded-xl border border-[#e6e0ed] bg-white">
            <input type="hidden" name="_token" value={data.csrfToken} />
            <div className="flex items-center gap-3 border-b border-[#eee9f3] bg-[#f7f3fc] px-4 py-3 sm:px-5">
                <Initial name={data.user.name} />
                <label htmlFor="dashboard-post" className="text-sm font-semibold">Write a post</label>
            </div>
            <div className="flex flex-col gap-3 p-4 sm:p-5">
                <textarea
                    id="dashboard-post"
                    name="description"
                    rows={3}
                    maxLength={255}
                    required
                    value={draft}
                    onChange={(event) => setDraft(event.target.value)}
                    aria-invalid={Boolean(data.error)}
                    aria-describedby={data.error ? 'dashboard-post-error dashboard-post-limit' : 'dashboard-post-limit'}
                    placeholder="What’s worth sharing today?"
                    className={`w-full resize-y rounded-lg border border-[#e6e0ed] bg-[#fbf9fd] px-3 py-3 text-sm leading-6 placeholder:text-[#6d6479] ${focus}`}
                />
                {data.error && <p id="dashboard-post-error" role="alert" className="text-sm text-red-700">{data.error}</p>}
                <div className="flex items-center justify-between gap-3">
                    <span id="dashboard-post-limit" className="text-xs tabular-nums text-[#62596f]">{draft.length}/255 characters</span>
                    <button type="submit" disabled={!draft.trim()} className={`inline-flex min-h-10 items-center gap-2 rounded-lg bg-violet-700 px-4 text-sm font-semibold text-white transition-colors hover:bg-violet-800 disabled:opacity-55 ${focus}`}>
                        <Send size={16} aria-hidden="true" />
                        Publish
                    </button>
                </div>
            </div>
        </form>
    );
}

function FeedPostCard({ post }: { post: FeedPost }) {
    return (
        <article className="flex min-w-0 items-start gap-3 p-4 sm:p-5">
            <Initial name={post.author} />
            <div className="min-w-0 flex-1">
                <div className="flex flex-wrap items-baseline gap-x-3 gap-y-1 text-sm">
                    <p className="font-semibold [overflow-wrap:anywhere]">{post.author}</p>
                    {post.date && <time dateTime={post.createdAt ?? undefined} className="text-xs text-[#62596f]">{post.date}</time>}
                </div>
                <p className="mt-2 whitespace-pre-wrap text-[15px] leading-6 [overflow-wrap:anywhere]">{post.description}</p>
                <a href={post.url} className={`mt-2 inline-flex items-center gap-2 rounded text-sm font-medium text-violet-800 hover:underline ${focus}`}>
                    Open post <ArrowRight size={16} aria-hidden="true" />
                </a>
            </div>
        </article>
    );
}

function Dashboard({ data }: { data: DashboardData }) {
    const filters = [
        { title: 'All posts', url: data.allUrl, active: !data.onlyMine, icon: House },
        { title: 'My posts', url: data.mineUrl, active: data.onlyMine, icon: PenLine },
    ];

    return (
        <div className="min-h-[calc(100svh-4rem)] bg-[#f8f6fb] text-[#241e2c]">
            <div className="mx-auto grid max-w-[84rem] gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:grid-cols-[minmax(0,1fr)_15rem] lg:gap-8 xl:grid-cols-[11rem_minmax(0,1fr)_16rem] xl:px-8">
                <nav aria-label="Feed navigation" className="hidden xl:sticky xl:top-24 xl:flex xl:self-start xl:flex-col xl:gap-1">
                    {filters.map(({ title, url, active, icon: Icon }) => (
                        <a key={url} href={url} aria-current={active ? 'page' : undefined} className={`${quietLink} aria-[current=page]:bg-[#eee8f9] aria-[current=page]:text-violet-800`}>
                            <Icon size={18} aria-hidden="true" /> {title}
                        </a>
                    ))}
                    <div className="my-3 border-t border-[#e6e0ed]" />
                    <a href={data.postsUrl} className={quietLink}><BookOpen size={18} aria-hidden="true" /> Post archive</a>
                    <a href={data.profileUrl} className={quietLink}><Settings size={18} aria-hidden="true" /> Profile settings</a>
                </nav>

                <div className="flex min-w-0 flex-col gap-6">
                    <header>
                        <h1 className="text-3xl font-semibold tracking-tight sm:text-4xl">Feed</h1>
                        <p className="mt-2 text-sm text-[#62596f]">Read what people are sharing and add a post of your own.</p>
                    </header>

                    <Composer data={data} />

                    <section aria-label="Recent posts" className="overflow-hidden rounded-xl border border-[#e6e0ed] bg-white">
                        <div className="flex flex-wrap items-center justify-between gap-x-3 border-b border-[#e6e0ed] px-4 sm:px-5">
                            <nav aria-label="Filter posts" className="flex gap-4">
                                {filters.map(({ title, url, active }) => (
                                    <a key={url} href={url} aria-current={active ? 'page' : undefined} className={`flex min-h-12 items-center border-b-2 border-transparent px-1 text-sm font-medium text-[#62596f] hover:text-violet-800 aria-[current=page]:border-violet-700 aria-[current=page]:text-violet-800 ${focus}`}>
                                        {title}
                                    </a>
                                ))}
                            </nav>
                            <span className="flex items-center gap-1.5 text-xs text-[#62596f]"><ArrowDown size={14} aria-hidden="true" /> Newest first</span>
                        </div>
                        {data.posts.length ? (
                            <div className="divide-y divide-[#e6e0ed]">{data.posts.map((post) => <FeedPostCard key={post.id} post={post} />)}</div>
                        ) : (
                            <div className="flex flex-col items-center gap-2 px-4 py-8 text-center sm:py-10">
                                <span className="mb-1 grid size-10 place-items-center rounded-lg bg-[#f3eef9] text-violet-800"><BookOpen size={20} aria-hidden="true" /></span>
                                <p className="text-base font-semibold">{data.previousPage ? 'No posts on this page' : data.onlyMine ? 'You haven’t posted yet' : 'The feed is empty'}</p>
                                {!data.previousPage && <p className="text-sm text-[#62596f]">Use the composer above to share {data.onlyMine ? 'your first post' : 'something'}.</p>}
                            </div>
                        )}
                        {(data.previousPage || data.nextPage) && (
                            <nav aria-label="Feed pages" className="flex flex-wrap justify-between gap-2 border-t border-[#e6e0ed] p-3">
                                {data.previousPage && <a className={quietLink} href={data.previousPage}><ArrowLeft size={16} aria-hidden="true" /> Newer posts</a>}
                                {data.nextPage && <a className={`ml-auto ${quietLink}`} href={data.nextPage}>Older posts <ArrowRight size={16} aria-hidden="true" /></a>}
                            </nav>
                        )}
                    </section>
                </div>

                <aside aria-label="Your activity" className="min-w-0 lg:sticky lg:top-24 lg:self-start">
                    <section className="rounded-xl border border-[#e6e0ed] bg-white p-4">
                        <div className="flex items-center gap-3">
                            <Initial name={data.user.name} />
                            <div className="min-w-0">
                                <h2 className="text-sm font-semibold [overflow-wrap:anywhere]">{data.user.name}</h2>
                                {data.user.memberSince && <p className="mt-1 text-xs text-[#62596f]">Joined {data.user.memberSince}</p>}
                            </div>
                        </div>
                        <dl className="mt-4 grid grid-cols-2 gap-3 border-y border-[#eee9f3] py-4 text-sm">
                            <div><dt className="text-xs text-[#62596f]">Your posts</dt><dd className="mt-1 font-semibold tabular-nums">{data.stats.mine}</dd></div>
                            <div><dt className="text-xs text-[#62596f]">Total posts</dt><dd className="mt-1 font-semibold tabular-nums">{data.stats.total}</dd></div>
                        </dl>
                        <a href={data.profileUrl} className={`mt-3 ${quietLink}`}><UserRound size={16} aria-hidden="true" /> Edit profile</a>
                    </section>
                </aside>
            </div>
        </div>
    );
}

const container = document.getElementById('dashboard');
const dataElement = document.getElementById('dashboard-data');

if (container && dataElement?.textContent) {
    const data = JSON.parse(dataElement.textContent) as DashboardData;
    createRoot(container).render(
        <StrictMode>
            <Dashboard data={data} />
        </StrictMode>,
    );
}
