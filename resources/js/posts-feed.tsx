import { StrictMode, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { MessageCircle, Share, Trash2, User } from 'lucide-react';
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Textarea } from '@/components/ui/textarea';

type FeedPost = {
    id: number;
    title: string;
    author: string;
    handle: string;
    date: string;
    createdAt: string;
    url: string;
    updateUrl: string;
    canEdit: boolean;
};

type ApiPost = {
    id: number;
    description: string;
    created_at: string;
    user: { name: string };
};

type FeedData = {
    posts: FeedPost[];
    storeUrl: string;
    currentUser: { name: string; handle: string };
};

function handleFromName(name: string): string {
    return `@${name.toLowerCase().replace(/[^a-z0-9]/g, '') || 'user'}`;
}

function formatTimestamp(iso: string): string {
    const date = new Date(iso);

    if (Number.isNaN(date.getTime())) {
        return '';
    }

    const month = date.toLocaleString('en-US', { month: 'short' });
    const time = date.toLocaleTimeString('en-US', {
        hour: 'numeric',
        minute: '2-digit',
    });

    return `${month} ${date.getDate()}, ${date.getFullYear()} · ${time}`;
}

function mapApiPost(apiPost: ApiPost, storeUrl: string): FeedPost {
    return {
        id: apiPost.id,
        title: apiPost.description,
        author: apiPost.user.name,
        handle: handleFromName(apiPost.user.name),
        date: formatTimestamp(apiPost.created_at),
        createdAt: apiPost.created_at,
        url: `${storeUrl}/${apiPost.id}`,
        updateUrl: `${storeUrl}/${apiPost.id}`,
        canEdit: true,
    };
}

function csrfToken(): string {
    return (
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content') ?? ''
    );
}

async function sendPost(
    url: string,
    method: 'POST' | 'PUT',
    description: string,
): Promise<ApiPost> {
    const response = await fetch(url, {
        method,
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
        },
        body: JSON.stringify({ description }),
    });

    const data = (await response.json().catch(() => null)) as
        | (ApiPost & { errors?: { description?: string[] } })
        | null;

    if (!response.ok) {
        throw new Error(
            data?.errors?.description?.[0] ?? 'Something went wrong. Try again.',
        );
    }

    if (!data) {
        throw new Error('Something went wrong. Try again.');
    }

    return data;
}

function DefaultAvatar({ name }: { name: string }) {
    return (
        <Avatar size="lg" aria-label={name}>
            <AvatarFallback className="bg-[#cfd9de] text-white">
                <User className="icon-morph h-5 w-5" aria-hidden="true" />
            </AvatarFallback>
        </Avatar>
    );
}

function PostsFeed({ data }: { data: FeedData }) {
    const [posts, setPosts] = useState<FeedPost[]>(data.posts);
    const [draft, setDraft] = useState('');
    const [submitting, setSubmitting] = useState(false);
    const [composeError, setComposeError] = useState<string | null>(null);

    const [editingId, setEditingId] = useState<number | null>(null);
    const [editDraft, setEditDraft] = useState('');
    const [savingId, setSavingId] = useState<number | null>(null);
    const [editError, setEditError] = useState<string | null>(null);

    const [selectedId, setSelectedId] = useState<number | null>(null);
    const [deletingId, setDeletingId] = useState<number | null>(null);
    const selectedPost = posts.find((post) => post.id === selectedId) ?? null;

    function openPost(post: FeedPost, event?: React.MouseEvent) {
        if (event && (event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0)) {
            return;
        }

        setSelectedId(post.id);
    }

    function closePost() {
        setSelectedId(null);
        setEditingId(null);
        setEditError(null);
    }

    async function deletePost(post: FeedPost) {
        if (deletingId !== null || !window.confirm('Delete this post?')) {
            return;
        }

        setDeletingId(post.id);

        try {
            const response = await fetch(post.updateUrl, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                },
            });

            if (!response.ok) {
                throw new Error('Could not delete post.');
            }

            setPosts((current) => current.filter((item) => item.id !== post.id));
            closePost();
        } catch {
            setDeletingId(null);
        }
    }

    async function createPost(event: React.FormEvent) {
        event.preventDefault();

        if (!draft.trim() || submitting) {
            return;
        }

        setSubmitting(true);
        setComposeError(null);

        try {
            const apiPost = await sendPost(data.storeUrl, 'POST', draft.trim());
            setPosts((current) => [mapApiPost(apiPost, data.storeUrl), ...current]);
            setDraft('');
        } catch (error) {
            setComposeError(
                error instanceof Error ? error.message : 'Could not create post.',
            );
        } finally {
            setSubmitting(false);
        }
    }

    function startEditing(post: FeedPost) {
        setEditingId(post.id);
        setEditDraft(post.title);
        setEditError(null);
    }

    async function saveEdit(post: FeedPost) {
        if (!editDraft.trim() || savingId !== null) {
            return;
        }

        setSavingId(post.id);
        setEditError(null);

        try {
            const apiPost = await sendPost(post.updateUrl, 'PUT', editDraft.trim());

            setPosts((current) =>
                current.map((item) =>
                    item.id === post.id
                        ? { ...item, title: apiPost.description }
                        : item,
                ),
            );
            setEditingId(null);
        } catch (error) {
            setEditError(
                error instanceof Error ? error.message : 'Could not update post.',
            );
        } finally {
            setSavingId(null);
        }
    }

    return (
        <div className="overflow-hidden rounded-2xl bg-white ring-1 ring-black/5">
            {/* Composer */}
            <div className="border-b border-[#eff3f4] px-4 py-3">
                <div className="flex gap-3">
                    <DefaultAvatar name={data.currentUser.name} />

                    <form className="min-w-0 flex-1" onSubmit={createPost}>
                        <Textarea
                            value={draft}
                            onChange={(event) => setDraft(event.target.value)}
                            placeholder="What's happening?"
                            rows={2}
                            maxLength={255}
                            aria-label="Post description"
                            className="resize-none border-0 px-0 text-[17px] shadow-none focus-visible:border-transparent focus-visible:ring-0"
                        />

                        {composeError ? (
                            <p className="mt-1 text-[13px] text-destructive" role="alert">
                                {composeError}
                            </p>
                        ) : null}

                        <div className="mt-1 flex items-center justify-end gap-3">
                            <span className="text-xs text-[#536471]">
                                {draft.length}/255
                            </span>
                            <Button
                                type="submit"
                                size="sm"
                                disabled={!draft.trim() || submitting}
                                className="rounded-full bg-[#7c3aed] px-5 text-white hover:bg-[#6d28d9]"
                            >
                                {submitting ? 'Posting…' : 'Post'}
                            </Button>
                        </div>
                    </form>
                </div>
            </div>

            {/* Timeline */}
            {posts.length === 0 ? (
                <p className="px-4 py-10 text-center text-[15px] text-[#536471]">
                    No posts yet. Share the first one above.
                </p>
            ) : (
                posts.map((post) => (
                    <article
                        key={post.id}
                        className="relative isolate border-b border-[#eff3f4] px-4 py-3 transition-colors last:border-b-0 hover:bg-[#f7f9f9]"
                    >
                        {editingId !== post.id && (
                            <button
                                type="button"
                                aria-label={`View post by ${post.author}: ${post.title}`}
                                aria-haspopup="dialog"
                                onClick={(event) => openPost(post, event)}
                                className="absolute inset-0 z-0 cursor-pointer focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-violet-700"
                            />
                        )}
                        <div className="flex gap-3">
                            <div className="flex shrink-0 items-center">
                                <DefaultAvatar name={post.author} />
                            </div>

                            <div className="min-w-0 flex-1">
                                <div className="flex items-baseline gap-1.5">
                                    <span className="truncate text-[15px] font-bold text-[#0f1419]">
                                        {post.author}
                                    </span>
                                    <span className="truncate text-[14px] text-[#536471]">
                                        {post.handle}
                                    </span>
                                </div>

                                {editingId === post.id ? (
                                    <div className="mt-1">
                                        <Textarea
                                            value={editDraft}
                                            onChange={(event) =>
                                                setEditDraft(event.target.value)
                                            }
                                            rows={3}
                                            maxLength={255}
                                            autoFocus
                                            aria-label="Edit post"
                                            className="resize-none text-[15px]"
                                        />

                                        {editError ? (
                                            <p
                                                className="mt-1 text-[13px] text-destructive"
                                                role="alert"
                                            >
                                                {editError}
                                            </p>
                                        ) : null}

                                        <div className="mt-2 flex items-center justify-end gap-2">
                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="sm"
                                                onClick={() => setEditingId(null)}
                                                className="rounded-full"
                                            >
                                                Cancel
                                            </Button>
                                            <Button
                                                type="button"
                                                size="sm"
                                                disabled={
                                                    !editDraft.trim() ||
                                                    savingId === post.id
                                                }
                                                onClick={() => void saveEdit(post)}
                                                className="rounded-full bg-[#7c3aed] text-white hover:bg-[#6d28d9]"
                                            >
                                                {savingId === post.id ? 'Saving…' : 'Save'}
                                            </Button>
                                        </div>
                                    </div>
                                ) : (
                                    <>
                                        <p className="mt-0.5 text-[15px] leading-relaxed text-[#0f1419] [overflow-wrap:anywhere]">
                                            {post.title}
                                        </p>

                                        <div className="mt-3 flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                                            <time
                                                dateTime={post.createdAt || undefined}
                                                title={post.createdAt || undefined}
                                                className="text-[13px] text-[#536471]"
                                            >
                                                {post.date}
                                            </time>

                                            <div className="relative z-10 ml-auto flex shrink-0 items-center gap-1 text-[#536471]">
                                                {post.canEdit ? (
                                                    <Button
                                                        type="button"
                                                        variant="ghost"
                                                        size="sm"
                                                        onClick={() => startEditing(post)}
                                                        className="rounded-full text-violet-600 hover:bg-violet-50 hover:text-violet-700"
                                                    >
                                                        Edit
                                                    </Button>
                                                ) : null}

                                                <button
                                                    type="button"
                                                    aria-label="Reply"
                                                    title="Reply"
                                                    onClick={(event) => openPost(post, event)}
                                                    className="icon-btn grid size-11 place-items-center rounded-full transition hover:bg-violet-50 hover:text-violet-600"
                                                >
                                                    <MessageCircle
                                                        className="icon-morph h-[18px] w-[18px]"
                                                        aria-hidden="true"
                                                    />
                                                </button>

                                                <button
                                                    type="button"
                                                    aria-label="Share"
                                                    title="Share"
                                                    onClick={(event) => openPost(post, event)}
                                                    className="icon-btn grid size-11 place-items-center rounded-full transition hover:bg-violet-50 hover:text-violet-600"
                                                >
                                                    <Share
                                                        className="icon-morph icon-bob h-[18px] w-[18px]"
                                                        aria-hidden="true"
                                                    />
                                                </button>
                                            </div>
                                        </div>
                                    </>
                                )}
                            </div>
                        </div>
                    </article>
                ))
            )}

            <Dialog
                open={selectedPost !== null}
                onOpenChange={(open) => {
                    if (!open) {
                        closePost();
                    }
                }}
            >
                <DialogContent className="max-h-[calc(100dvh-1.5rem)] overflow-y-auto p-0 sm:max-h-[90dvh] sm:max-w-[600px] [&_[data-slot=dialog-close]]:size-11">
                    {selectedPost ? (
                        <div className="p-4 sm:p-5">
                            <DialogHeader>
                                <DialogTitle className="sr-only">
                                    Post by {selectedPost.author}
                                </DialogTitle>
                            </DialogHeader>

                            <div className="flex gap-3">
                                <DefaultAvatar name={selectedPost.author} />

                                <div className="min-w-0 flex-1 pr-10">
                                    <div className="flex items-baseline gap-1.5">
                                        <span className="truncate text-[15px] font-bold text-[#0f1419]">
                                            {selectedPost.author}
                                        </span>
                                        <span className="truncate text-[14px] text-[#536471]">
                                            {selectedPost.handle}
                                        </span>
                                    </div>

                                    {editingId === selectedPost.id ? (
                                        <div className="mt-1">
                                            <Textarea
                                                value={editDraft}
                                                onChange={(event) =>
                                                    setEditDraft(event.target.value)
                                                }
                                                rows={3}
                                                maxLength={255}
                                                autoFocus
                                                aria-label="Edit post"
                                                className="resize-none text-[15px]"
                                            />

                                            {editError ? (
                                                <p
                                                    className="mt-1 text-[13px] text-destructive"
                                                    role="alert"
                                                >
                                                    {editError}
                                                </p>
                                            ) : null}

                                            <div className="mt-2 flex items-center justify-end gap-2">
                                                <Button
                                                    type="button"
                                                    variant="ghost"
                                                    size="sm"
                                                    onClick={() => setEditingId(null)}
                                                    className="rounded-full"
                                                >
                                                    Cancel
                                                </Button>
                                                <Button
                                                    type="button"
                                                    size="sm"
                                                    disabled={
                                                        !editDraft.trim() ||
                                                        savingId === selectedPost.id
                                                    }
                                                    onClick={() => void saveEdit(selectedPost)}
                                                    className="rounded-full bg-[#7c3aed] text-white hover:bg-[#6d28d9]"
                                                >
                                                    {savingId === selectedPost.id
                                                        ? 'Saving…'
                                                        : 'Save'}
                                                </Button>
                                            </div>
                                        </div>
                                    ) : (
                                        <p className="mt-1 whitespace-pre-wrap text-[16px] leading-relaxed text-[#0f1419] [overflow-wrap:anywhere]">
                                            {selectedPost.title}
                                        </p>
                                    )}
                                </div>
                            </div>

                            <div className="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-[#eff3f4] pt-3">
                                <time
                                    dateTime={selectedPost.createdAt || undefined}
                                    title={selectedPost.createdAt || undefined}
                                    className="text-[13px] text-[#536471]"
                                >
                                    {selectedPost.date}
                                </time>

                                {selectedPost.canEdit ? (
                                    <div className="flex shrink-0 items-center gap-2">
                                        {editingId !== selectedPost.id ? (
                                            <Button
                                                type="button"
                                                variant="ghost"
                                                size="sm"
                                                onClick={() => startEditing(selectedPost)}
                                                className="rounded-full text-violet-600 hover:bg-violet-50 hover:text-violet-700"
                                            >
                                                Edit
                                            </Button>
                                        ) : null}

                                        <Button
                                            type="button"
                                            variant="ghost"
                                            size="sm"
                                            disabled={deletingId === selectedPost.id}
                                            onClick={() => void deletePost(selectedPost)}
                                            className="icon-btn rounded-full text-destructive hover:bg-red-50 hover:text-destructive"
                                        >
                                            <Trash2 className="icon-morph icon-wiggle h-4 w-4" aria-hidden="true" />
                                            {deletingId === selectedPost.id
                                                ? 'Deleting…'
                                                : 'Delete'}
                                        </Button>
                                    </div>
                                ) : null}
                            </div>
                        </div>
                    ) : null}
                </DialogContent>
            </Dialog>
        </div>
    );
}

const container = document.getElementById('posts-feed');

if (container) {
    let data: FeedData = {
        posts: [],
        storeUrl: '/posts',
        currentUser: { name: '', handle: '' },
    };

    try {
        const dataElement = document.getElementById('posts-feed-data');
        data = JSON.parse(dataElement?.textContent ?? '{}') as FeedData;
    } catch {
        data = { posts: [], storeUrl: '/posts', currentUser: { name: '', handle: '' } };
    }

    createRoot(container).render(
        <StrictMode>
            <PostsFeed data={data} />
        </StrictMode>,
    );
}
