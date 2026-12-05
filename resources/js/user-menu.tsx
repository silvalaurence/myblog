import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { ChevronDown, LogOut, User, UserRound } from 'lucide-react';
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';

type UserMenuData = {
    name: string;
    email: string;
    handle: string;
    profileUrl: string;
    logoutUrl: string;
    csrfToken: string;
};

function UserMenu({ data }: { data: UserMenuData }) {
    return (
        <DropdownMenu>
            <DropdownMenuTrigger
                render={
                    <Button variant="ghost" size="sm" className="icon-btn gap-2 rounded-full px-2">
                        <Avatar size="sm" aria-hidden="true">
                            <AvatarFallback className="bg-[#cfd9de] text-white">
                                <User className="icon-morph h-4 w-4" aria-hidden="true" />
                            </AvatarFallback>
                        </Avatar>
                        <span className="hidden max-w-36 truncate md:inline">{data.name}</span>
                        <ChevronDown
                            className="icon-morph h-4 w-4 text-[#536471]"
                            aria-hidden="true"
                        />
                    </Button>
                }
            />

            <DropdownMenuContent align="end" className="w-60 p-1.5">
                <DropdownMenuLabel className="px-2 py-1.5">
                    <span className="block truncate text-sm font-semibold text-foreground">
                        {data.name}
                    </span>
                    <span className="block truncate text-xs font-normal text-muted-foreground">
                        {data.handle} · {data.email}
                    </span>
                </DropdownMenuLabel>

                <DropdownMenuSeparator />

                <DropdownMenuItem
                    closeOnClick={false}
                    className="cursor-pointer px-2 py-2"
                    render={<a href={data.profileUrl} />}
                >
                    <UserRound aria-hidden="true" />
                    Profile
                </DropdownMenuItem>

                <form
                    id="user-menu-logout-form"
                    method="POST"
                    action={data.logoutUrl}
                    className="hidden"
                >
                    <input type="hidden" name="_token" value={data.csrfToken} />
                </form>

                <DropdownMenuItem
                    variant="destructive"
                    closeOnClick={false}
                    className="cursor-pointer px-2 py-2"
                    render={<button type="submit" form="user-menu-logout-form" />}
                >
                    <LogOut aria-hidden="true" />
                    Log Out
                </DropdownMenuItem>
            </DropdownMenuContent>
        </DropdownMenu>
    );
}

const container = document.getElementById('user-menu');

if (container) {
    let data: UserMenuData | null = null;

    try {
        const dataElement = document.getElementById('user-menu-data');
        data = JSON.parse(dataElement?.textContent ?? 'null') as UserMenuData | null;
    } catch {
        data = null;
    }

    if (data) {
        createRoot(container).render(
            <StrictMode>
                <UserMenu data={data} />
            </StrictMode>,
        );
    }
}
