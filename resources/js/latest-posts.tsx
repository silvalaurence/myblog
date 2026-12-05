import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import {
    Card,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';

type LatestPost = {
    id: number;
    title: string;
    author: string;
    date: string;
    createdAt: string;
    url: string;
};

function handleFromName(name: string): string {
    const handle = name
        .toLowerCase()
        .replace(/[^a-z0-9]/g, '');

    return `@${handle || 'user'}`;
}

function DefaultProfile() {
    return (
        <svg
            viewBox="0 0 40 40"
            className="h-full w-full"
            aria-hidden="true"
        >
            <circle cx="20" cy="14.5" r="6.5" fill="#ffffff" opacity="0.95" />
            <path
                d="M6.5 35.5c1.8-6.8 7-10.2 13.5-10.2s11.7 3.4 13.5 10.2Z"
                fill="#ffffff"
                opacity="0.95"
            />
        </svg>
    );
}

function PostCard({ post }: { post: LatestPost }) {
    return (
        <Card className="bg-white py-0 text-left shadow-[0_1px_2px_rgba(16,24,40,0.06),0_10px_28px_-14px_rgba(16,24,40,0.22)] transition hover:bg-[#f7f9f9] hover:shadow-[0_2px_4px_rgba(16,24,40,0.07),0_18px_36px_-14px_rgba(16,24,40,0.28)]">
            <div className="flex gap-3 p-4 sm:p-5">
                <a
                    href={post.url}
                    aria-label={post.author}
                    className="h-11 w-11 shrink-0 overflow-hidden rounded-full bg-[#cfd9de]"
                >
                    <DefaultProfile />
                </a>

                <div className="min-w-0 flex-1">
                    <div className="flex items-center gap-1.5">
                        <a
                            href={post.url}
                            className="truncate text-[15px] font-bold text-[#0f1419] hover:underline"
                        >
                            {post.author}
                        </a>
                        <span className="truncate text-[15px] text-[#536471]">
                            {handleFromName(post.author)}
                        </span>
                    </div>

                    <p className="mt-0.5 text-[15px] leading-relaxed text-[#0f1419] [overflow-wrap:anywhere]">
                        <a href={post.url} className="hover:underline">
                            {post.title}
                        </a>
                    </p>

                    {post.date ? (
                        <div className="mt-3">
                            <time
                                dateTime={post.createdAt || undefined}
                                title={post.createdAt || undefined}
                                className="text-[13px] text-[#536471]"
                            >
                                {post.date}
                            </time>
                        </div>
                    ) : null}
                </div>
            </div>
        </Card>
    );
}

function LatestPosts({ posts }: { posts: LatestPost[] }) {
    if (posts.length === 0) {
        return (
            <Card className="mx-auto max-w-md bg-white text-center">
                <CardHeader>
                    <CardTitle>No posts yet</CardTitle>
                    <CardDescription>
                        Check back soon for the latest posts.
                    </CardDescription>
                </CardHeader>
            </Card>
        );
    }

    return (
        <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            {posts.map((post) => (
                <PostCard key={post.id} post={post} />
            ))}
        </div>
    );
}

const container = document.getElementById('latest-posts-cards');

if (container) {
    let posts: LatestPost[] = [];

    try {
        const dataElement = document.getElementById('latest-posts-data');
        posts = JSON.parse(dataElement?.textContent ?? '[]') as LatestPost[];
    } catch {
        posts = [];
    }

    createRoot(container).render(
        <StrictMode>
            <LatestPosts posts={posts} />
        </StrictMode>,
    );
}
