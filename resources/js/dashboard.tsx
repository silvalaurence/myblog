import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import {
    ArrowRight,
    CalendarDays,
    FileText,
    SquarePen,
    User,
} from 'lucide-react';
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Button, buttonVariants } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Separator } from '@/components/ui/separator';

type RecentPost = {
    id: number;
    title: string;
    date: string;
    createdAt: string;
    url: string;
};

type DashboardData = {
    user: {
        name: string;
        handle: string;
        email: string;
        memberSince: string;
    };
    stats: {
        totalPosts: number;
        myPosts: number;
    };
    recentPosts: RecentPost[];
    postsUrl: string;
};

function Dashboard({ data }: { data: DashboardData }) {
    const firstName = data.user.name.split(/\s+/)[0] ?? data.user.name;

    const stats = [
        {
            label: 'Total posts',
            value: String(data.stats.totalPosts),
            icon: FileText,
        },
        {
            label: 'My posts',
            value: String(data.stats.myPosts),
            icon: SquarePen,
        },
        {
            label: 'Member since',
            value: data.user.memberSince,
            icon: CalendarDays,
        },
    ];

    return (
        <div className="flex flex-col gap-5">
            <div className="flex flex-wrap items-center gap-4">
                <Avatar aria-hidden="true" className="size-14">
                    <AvatarFallback className="bg-[#cfd9de] text-white">
                        <User className="h-6 w-6" aria-hidden="true" />
                    </AvatarFallback>
                </Avatar>

                <div className="min-w-0 flex-1">
                    <h1 className="truncate text-[28px] font-bold leading-tight tracking-[-0.02em] text-black sm:text-[32px]">
                        Welcome back, {firstName}
                    </h1>
                    <p className="mt-0.5 truncate text-[14px] text-[#536471]">
                        {data.user.handle} · {data.user.email}
                    </p>
                </div>

                <div className="flex items-center gap-2">
                    <a
                        href={data.postsUrl}
                        className={buttonVariants({ variant: 'outline', size: 'sm' })}
                    >
                        View posts
                    </a>
                    <a
                        href={data.postsUrl}
                        className={buttonVariants({ size: 'sm' })}
                    >
                        New post
                        <ArrowRight className="h-3.5 w-3.5" aria-hidden="true" />
                    </a>
                </div>
            </div>

            <div className="grid gap-4 sm:grid-cols-3">
                {stats.map((stat) => {
                    const Icon = stat.icon;

                    return (
                        <Card
                            key={stat.label}
                            className="bg-white shadow-[0_1px_2px_rgba(16,24,40,0.06),0_10px_28px_-14px_rgba(16,24,40,0.22)]"
                        >
                            <CardHeader className="pb-1">
                                <div className="flex items-center justify-between">
                                    <CardDescription>{stat.label}</CardDescription>
                                    <span className="flex h-8 w-8 items-center justify-center rounded-full bg-violet-50 text-violet-600">
                                        <Icon className="h-4 w-4" aria-hidden="true" />
                                    </span>
                                </div>
                            </CardHeader>
                            <CardContent>
                                <CardTitle className="text-[26px] font-bold tracking-[-0.02em]">
                                    {stat.value}
                                </CardTitle>
                            </CardContent>
                        </Card>
                    );
                })}
            </div>

            <Card className="bg-white py-0 shadow-[0_1px_2px_rgba(16,24,40,0.06),0_10px_28px_-14px_rgba(16,24,40,0.22)]">
                <CardHeader className="px-4 pt-4 sm:px-5">
                    <div className="flex items-center justify-between gap-3">
                        <CardTitle className="text-[16px]">Your latest posts</CardTitle>
                        <Badge variant="secondary">{data.stats.myPosts}</Badge>
                    </div>
                </CardHeader>

                <Separator className="mt-3" />

                {data.recentPosts.length === 0 ? (
                    <p className="px-4 py-8 text-center text-[14px] text-[#536471] sm:px-5">
                        No posts yet. Create your first one from the posts page.
                    </p>
                ) : (
                    <ul className="divide-y divide-border">
                        {data.recentPosts.map((post) => (
                            <li key={post.id}>
                                <a
                                    href={post.url}
                                    className="block px-4 py-3 transition hover:bg-[#f7f9f9] sm:px-5"
                                >
                                    <span className="line-clamp-2 text-[15px] leading-snug text-[#0f1419]">
                                        {post.title}
                                    </span>
                                    <time
                                        dateTime={post.createdAt || undefined}
                                        title={post.createdAt || undefined}
                                        className="mt-1 block text-[12px] text-[#536471]"
                                    >
                                        {post.date}
                                    </time>
                                </a>
                            </li>
                        ))}
                    </ul>
                )}
            </Card>

            <div className="flex justify-end">
                <Button
                    type="button"
                    variant="ghost"
                    size="sm"
                    className="text-violet-600 hover:bg-violet-50 hover:text-violet-700"
                    onClick={() => {
                        window.location.href = data.postsUrl;
                    }}
                >
                    Open posts
                    <ArrowRight className="h-3.5 w-3.5" aria-hidden="true" />
                </Button>
            </div>
        </div>
    );
}

const container = document.getElementById('dashboard');

if (container) {
    let data: DashboardData | null = null;

    try {
        const dataElement = document.getElementById('dashboard-data');
        data = JSON.parse(dataElement?.textContent ?? 'null') as DashboardData | null;
    } catch {
        data = null;
    }

    if (data) {
        createRoot(container).render(
            <StrictMode>
                <Dashboard data={data} />
            </StrictMode>,
        );
    }
}
