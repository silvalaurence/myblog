import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { LogOut, UserRound } from 'lucide-react';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';

type UserMenuData = {
    name: string;
    email: string;
    profileUrl: string;
    logoutUrl: string;
    csrfToken: string;
};

function UserMenu({ data }: { data: UserMenuData }) {
    const initial = Array.from(data.name.trim())[0]?.toLocaleUpperCase() || '?';

    return (
        <>
            <form id="user-menu-logout-form" method="POST" action={data.logoutUrl} hidden>
                <input type="hidden" name="_token" value={data.csrfToken} />
            </form>

            <DropdownMenu>
                <DropdownMenuTrigger
                    aria-label="Account menu"
                    render={
                        <Button variant="ghost" size="lg" className="min-h-11 min-w-11 gap-2 rounded-lg px-2 text-[#241e2c]">
                            <span aria-hidden="true" className="grid size-7 place-items-center rounded-full bg-[#eee8f9] text-xs font-semibold text-violet-800">{initial}</span>
                            <span className="hidden max-w-36 truncate md:inline">{data.name}</span>
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" aria-hidden="true" className="account-menu-chevron size-4 text-[#62596f]">
                                <path d="M4 6L8 10" vectorEffect="non-scaling-stroke" />
                                <path d="M8 10L12 6" vectorEffect="non-scaling-stroke" />
                            </svg>
                        </Button>
                    }
                />

                <DropdownMenuContent align="end" sideOffset={8} className="w-60 max-w-[calc(100vw-2rem)] p-1.5">
                    <DropdownMenuGroup>
                        <DropdownMenuLabel className="px-2 py-2">
                            <span className="block truncate text-sm font-semibold text-foreground">{data.name}</span>
                            <span className="mt-1 block truncate text-xs font-normal text-muted-foreground">{data.email}</span>
                        </DropdownMenuLabel>
                        <DropdownMenuSeparator />
                        <DropdownMenuItem closeOnClick={false} className="min-h-11 cursor-pointer px-2 py-2" render={<a href={data.profileUrl} />}>
                            <UserRound aria-hidden="true" />
                            Profile
                        </DropdownMenuItem>
                        <DropdownMenuItem nativeButton variant="destructive" className="min-h-11 w-full cursor-pointer px-2 py-2" render={<button type="submit" form="user-menu-logout-form" />}>
                            <LogOut aria-hidden="true" />
                            Log out
                        </DropdownMenuItem>
                    </DropdownMenuGroup>
                </DropdownMenuContent>
            </DropdownMenu>
        </>
    );
}

const container = document.getElementById('user-menu');
const dataElement = document.getElementById('user-menu-data');

if (container && dataElement?.textContent) {
    const data = JSON.parse(dataElement.textContent) as UserMenuData;
    createRoot(container).render(
        <StrictMode>
            <UserMenu data={data} />
        </StrictMode>,
    );
}
