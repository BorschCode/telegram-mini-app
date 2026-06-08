import { useEffect, useState } from 'react';

export interface TelegramWebAppState {
    webApp: TelegramWebApp | null;
    user: TelegramWebAppUser | null;
    initData: string;
    isReady: boolean;
    colorScheme: 'light' | 'dark';
    themeParams: TelegramThemeParams;
}

export function useTelegramWebApp(): TelegramWebAppState {
    const [state, setState] = useState<TelegramWebAppState>({
        webApp: null,
        user: null,
        initData: '',
        isReady: false,
        colorScheme: 'light',
        themeParams: {},
    });

    useEffect(() => {
        const tg = window.Telegram?.WebApp;

        if (!tg) {
            return;
        }

        tg.ready();
        tg.expand();

        setState({
            webApp: tg,
            user: tg.initDataUnsafe.user ?? null,
            initData: tg.initData,
            isReady: true,
            colorScheme: tg.colorScheme,
            themeParams: tg.themeParams,
        });
    }, []);

    return state;
}
