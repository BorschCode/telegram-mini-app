import { Head } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { useTelegramWebApp } from '@/hooks/use-telegram-webapp';

type Tab = 'info' | 'actions' | 'debug';

interface AuthResult {
    valid: boolean;
    telegram_user?: TelegramWebAppUser | null;
    laravel_user_id?: number | null;
    chat_type?: string | null;
    auth_date?: number | null;
    message?: string;
}

function UserAvatar({ user }: { user: TelegramWebAppUser | null }) {
    if (!user) {
        return (
            <div className="flex h-16 w-16 items-center justify-center rounded-full bg-[#2AABEE] text-2xl font-bold text-white">
                ?
            </div>
        );
    }

    const initials = [user.first_name?.[0], user.last_name?.[0]].filter(Boolean).join('').toUpperCase() || '?';

    if (user.photo_url) {
        return <img src={user.photo_url} alt={user.first_name} className="h-16 w-16 rounded-full object-cover" />;
    }

    return (
        <div className="flex h-16 w-16 items-center justify-center rounded-full bg-[#2AABEE] text-2xl font-bold text-white">
            {initials}
        </div>
    );
}

function Badge({ children, color = 'blue' }: { children: React.ReactNode; color?: 'blue' | 'green' | 'red' | 'gray' }) {
    const colors = {
        blue: 'bg-blue-100 text-blue-700',
        green: 'bg-green-100 text-green-700',
        red: 'bg-red-100 text-red-700',
        gray: 'bg-gray-100 text-gray-600',
    };

    return <span className={`inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ${colors[color]}`}>{children}</span>;
}

function InfoRow({ label, value }: { label: string; value: React.ReactNode }) {
    return (
        <div className="flex items-center justify-between py-2.5">
            <span className="text-sm text-gray-500">{label}</span>
            <span className="text-sm font-medium text-gray-900">{value ?? <span className="text-gray-400">—</span>}</span>
        </div>
    );
}

function ActionButton({
    onClick,
    children,
    variant = 'primary',
}: {
    onClick: () => void;
    children: React.ReactNode;
    variant?: 'primary' | 'secondary' | 'danger';
}) {
    const variants = {
        primary: 'bg-[#2AABEE] text-white hover:bg-[#229ED9] active:bg-[#1A8EC9]',
        secondary: 'bg-gray-100 text-gray-800 hover:bg-gray-200 active:bg-gray-300',
        danger: 'bg-red-500 text-white hover:bg-red-600 active:bg-red-700',
    };

    return (
        <button
            onClick={onClick}
            className={`w-full rounded-xl px-4 py-3 text-sm font-medium transition-colors ${variants[variant]}`}
        >
            {children}
        </button>
    );
}

export default function TelegramSandbox() {
    const { webApp, user, isReady, initData, colorScheme } = useTelegramWebApp();
    const [activeTab, setActiveTab] = useState<Tab>('info');
    const [authResult, setAuthResult] = useState<AuthResult | null>(null);
    const [isAuthenticating, setIsAuthenticating] = useState(false);
    const [logs, setLogs] = useState<string[]>([]);
    const [mainButtonVisible, setMainButtonVisible] = useState(false);

    const addLog = (msg: string) => {
        setLogs((prev) => [`[${new Date().toLocaleTimeString()}] ${msg}`, ...prev].slice(0, 30));
    };

    useEffect(() => {
        if (isReady && webApp) {
            addLog(`✅ WebApp ready — v${webApp.version} on ${webApp.platform}`);
            addLog(`🎨 Theme: ${webApp.colorScheme}`);
            addLog(`📐 Viewport: ${webApp.viewportHeight}px`);
        } else if (!window.Telegram?.WebApp) {
            addLog('⚠️ Not running inside Telegram');
        }
    }, [isReady, webApp]);

    const authenticate = async () => {
        if (!initData) {
            addLog('❌ No initData available');
            return;
        }

        setIsAuthenticating(true);
        addLog('🔐 Sending initData for validation…');

        try {
            const response = await fetch('/api/telegram/auth', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ init_data: initData }),
            });

            const result = (await response.json()) as AuthResult;
            setAuthResult(result);

            if (result.valid) {
                addLog(`✅ Auth valid — Laravel user ID: ${result.laravel_user_id}`);
                webApp?.HapticFeedback.notificationOccurred('success');
            } else {
                addLog(`❌ Auth failed: ${result.message}`);
                webApp?.HapticFeedback.notificationOccurred('error');
            }
        } catch {
            addLog('❌ Network error during authentication');
        } finally {
            setIsAuthenticating(false);
        }
    };

    const showAlert = () => {
        if (!webApp) return addLog('⚠️ Not in Telegram');
        webApp.showAlert('Hello from the Mini App sandbox! 👋', () => addLog('✅ Alert dismissed'));
    };

    const showConfirm = () => {
        if (!webApp) return addLog('⚠️ Not in Telegram');
        webApp.showConfirm('Do you like this Mini App?', (confirmed) => {
            addLog(confirmed ? '✅ User confirmed: Yes!' : '❌ User confirmed: No');
            webApp.HapticFeedback.notificationOccurred(confirmed ? 'success' : 'warning');
        });
    };

    const showPopup = () => {
        if (!webApp) return addLog('⚠️ Not in Telegram');
        webApp.showPopup(
            {
                title: 'Choose an option',
                message: 'Select one of the actions below:',
                buttons: [
                    { id: 'ok', type: 'ok' },
                    { id: 'cancel', type: 'cancel' },
                    { id: 'destructive', type: 'destructive', text: 'Delete' },
                ],
            },
            (id) => addLog(`🔘 Popup button pressed: ${id}`),
        );
    };

    const toggleMainButton = () => {
        if (!webApp) return addLog('⚠️ Not in Telegram');

        if (mainButtonVisible) {
            webApp.MainButton.hide();
            setMainButtonVisible(false);
            addLog('🔘 MainButton hidden');
        } else {
            webApp.MainButton.setText('Tap Me! 🚀').show();
            webApp.MainButton.onClick(() => {
                addLog('🔘 MainButton tapped');
                webApp.HapticFeedback.impactOccurred('medium');
            });
            setMainButtonVisible(true);
            addLog('🔘 MainButton shown');
        }
    };

    const triggerHaptic = (type: 'light' | 'medium' | 'heavy') => {
        if (!webApp) return addLog('⚠️ Not in Telegram');
        webApp.HapticFeedback.impactOccurred(type);
        addLog(`📳 Haptic impact: ${type}`);
    };

    const triggerNotification = (type: 'success' | 'warning' | 'error') => {
        if (!webApp) return addLog('⚠️ Not in Telegram');
        webApp.HapticFeedback.notificationOccurred(type);
        addLog(`🔔 Notification haptic: ${type}`);
    };

    const isDark = colorScheme === 'dark';

    return (
        <>
            <Head title="Telegram Mini App Sandbox" />

            <div
                className={`flex min-h-screen flex-col ${isDark ? 'bg-[#212121] text-white' : 'bg-[#F4F4F5] text-gray-900'}`}
            >
                {/* Header */}
                <div className={`px-4 pt-6 pb-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'} shadow-sm`}>
                    <div className="flex items-center gap-3">
                        <UserAvatar user={user} />
                        <div className="flex-1 overflow-hidden">
                            {user ? (
                                <>
                                    <div className="flex items-center gap-2">
                                        <h1 className="truncate text-lg font-semibold">
                                            {user.first_name} {user.last_name}
                                        </h1>
                                        {user.is_premium && <Badge color="blue">⭐ Premium</Badge>}
                                    </div>
                                    {user.username && (
                                        <p className={`text-sm ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>@{user.username}</p>
                                    )}
                                    <p className={`text-xs ${isDark ? 'text-gray-500' : 'text-gray-400'}`}>ID: {user.id}</p>
                                </>
                            ) : (
                                <>
                                    <h1 className="text-lg font-semibold">Mini App Sandbox</h1>
                                    <p className={`text-sm ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                        {isReady ? 'Running in Telegram' : 'Open inside Telegram to see user data'}
                                    </p>
                                </>
                            )}
                        </div>
                        <Badge color={isReady ? 'green' : 'gray'}>{isReady ? 'Live' : 'Preview'}</Badge>
                    </div>
                </div>

                {/* Tab bar */}
                <div className={`flex border-b ${isDark ? 'border-gray-700 bg-[#2C2C2E]' : 'border-gray-200 bg-white'}`}>
                    {(['info', 'actions', 'debug'] as Tab[]).map((tab) => (
                        <button
                            key={tab}
                            onClick={() => setActiveTab(tab)}
                            className={`flex-1 py-3 text-sm font-medium capitalize transition-colors ${
                                activeTab === tab
                                    ? 'border-b-2 border-[#2AABEE] text-[#2AABEE]'
                                    : isDark
                                      ? 'text-gray-400 hover:text-gray-200'
                                      : 'text-gray-500 hover:text-gray-800'
                            }`}
                        >
                            {tab}
                        </button>
                    ))}
                </div>

                {/* Tab content */}
                <div className="flex-1 overflow-y-auto p-4">
                    {/* INFO TAB */}
                    {activeTab === 'info' && (
                        <div className="space-y-3">
                            <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                <h2 className={`mb-1 text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                    WebApp
                                </h2>
                                <div className={`divide-y ${isDark ? 'divide-gray-700' : 'divide-gray-100'}`}>
                                    <InfoRow label="Version" value={webApp?.version ?? '—'} />
                                    <InfoRow label="Platform" value={webApp?.platform ?? '—'} />
                                    <InfoRow label="Color scheme" value={colorScheme} />
                                    <InfoRow label="Expanded" value={webApp?.isExpanded ? 'Yes' : 'No'} />
                                    <InfoRow label="Viewport height" value={webApp ? `${webApp.viewportHeight}px` : '—'} />
                                </div>
                            </div>

                            {user && (
                                <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                    <h2 className={`mb-1 text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                        Telegram User
                                    </h2>
                                    <div className={`divide-y ${isDark ? 'divide-gray-700' : 'divide-gray-100'}`}>
                                        <InfoRow label="ID" value={user.id} />
                                        <InfoRow label="First name" value={user.first_name} />
                                        <InfoRow label="Last name" value={user.last_name ?? null} />
                                        <InfoRow label="Username" value={user.username ? `@${user.username}` : null} />
                                        <InfoRow label="Language" value={user.language_code ?? null} />
                                        <InfoRow label="Premium" value={user.is_premium ? '⭐ Yes' : 'No'} />
                                    </div>
                                </div>
                            )}

                            <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                <h2 className={`mb-3 text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                    Server Auth
                                </h2>

                                {authResult ? (
                                    <div className="space-y-2">
                                        <div className={`flex items-center gap-2 rounded-xl p-3 ${authResult.valid ? 'bg-green-50' : 'bg-red-50'}`}>
                                            <span className="text-lg">{authResult.valid ? '✅' : '❌'}</span>
                                            <div>
                                                <p className={`text-sm font-medium ${authResult.valid ? 'text-green-700' : 'text-red-700'}`}>
                                                    {authResult.valid ? 'Signature valid' : 'Validation failed'}
                                                </p>
                                                {authResult.laravel_user_id && (
                                                    <p className="text-xs text-green-600">Laravel user #{authResult.laravel_user_id}</p>
                                                )}
                                                {authResult.message && (
                                                    <p className="text-xs text-red-600">{authResult.message}</p>
                                                )}
                                            </div>
                                        </div>
                                        <button
                                            onClick={() => setAuthResult(null)}
                                            className={`text-xs ${isDark ? 'text-gray-400' : 'text-gray-500'}`}
                                        >
                                            Clear result
                                        </button>
                                    </div>
                                ) : (
                                    <ActionButton onClick={authenticate} variant={isReady ? 'primary' : 'secondary'}>
                                        {isAuthenticating ? 'Validating…' : '🔐 Validate initData on server'}
                                    </ActionButton>
                                )}
                            </div>
                        </div>
                    )}

                    {/* ACTIONS TAB */}
                    {activeTab === 'actions' && (
                        <div className="space-y-3">
                            <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                <h2 className={`mb-3 text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                    UI Dialogs
                                </h2>
                                <div className="space-y-2">
                                    <ActionButton onClick={showAlert}>showAlert()</ActionButton>
                                    <ActionButton onClick={showConfirm} variant="secondary">showConfirm()</ActionButton>
                                    <ActionButton onClick={showPopup} variant="secondary">showPopup()</ActionButton>
                                </div>
                            </div>

                            <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                <h2 className={`mb-3 text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                    Main Button
                                </h2>
                                <ActionButton onClick={toggleMainButton} variant={mainButtonVisible ? 'danger' : 'primary'}>
                                    {mainButtonVisible ? 'Hide MainButton' : 'Show MainButton'}
                                </ActionButton>
                            </div>

                            <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                <h2 className={`mb-3 text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                    Haptic Feedback — Impact
                                </h2>
                                <div className="grid grid-cols-3 gap-2">
                                    {(['light', 'medium', 'heavy'] as const).map((type) => (
                                        <button
                                            key={type}
                                            onClick={() => triggerHaptic(type)}
                                            className={`rounded-xl py-3 text-sm font-medium capitalize transition-colors ${isDark ? 'bg-gray-700 text-gray-200 hover:bg-gray-600' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'}`}
                                        >
                                            {type}
                                        </button>
                                    ))}
                                </div>
                            </div>

                            <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                <h2 className={`mb-3 text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                    Haptic Feedback — Notification
                                </h2>
                                <div className="grid grid-cols-3 gap-2">
                                    {(['success', 'warning', 'error'] as const).map((type) => (
                                        <button
                                            key={type}
                                            onClick={() => triggerNotification(type)}
                                            className={`rounded-xl py-3 text-sm font-medium capitalize transition-colors ${
                                                type === 'success'
                                                    ? 'bg-green-100 text-green-700 hover:bg-green-200'
                                                    : type === 'warning'
                                                      ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200'
                                                      : 'bg-red-100 text-red-700 hover:bg-red-200'
                                            }`}
                                        >
                                            {type}
                                        </button>
                                    ))}
                                </div>
                            </div>

                            <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                <h2 className={`mb-3 text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                    App Controls
                                </h2>
                                <div className="space-y-2">
                                    <ActionButton
                                        onClick={() => {
                                            webApp?.expand();
                                            addLog('📐 expand() called');
                                        }}
                                        variant="secondary"
                                    >
                                        expand()
                                    </ActionButton>
                                    <ActionButton
                                        onClick={() => {
                                            webApp?.close();
                                            addLog('🚪 close() called');
                                        }}
                                        variant="danger"
                                    >
                                        close()
                                    </ActionButton>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* DEBUG TAB */}
                    {activeTab === 'debug' && (
                        <div className="space-y-3">
                            <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                <div className="mb-2 flex items-center justify-between">
                                    <h2 className={`text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                        Event Log
                                    </h2>
                                    <button
                                        onClick={() => setLogs([])}
                                        className="text-xs text-[#2AABEE]"
                                    >
                                        Clear
                                    </button>
                                </div>
                                <div className={`max-h-48 overflow-y-auto rounded-xl p-3 font-mono text-xs ${isDark ? 'bg-gray-800 text-gray-300' : 'bg-gray-50 text-gray-700'}`}>
                                    {logs.length === 0 ? (
                                        <span className="text-gray-400">No events yet…</span>
                                    ) : (
                                        logs.map((log, i) => (
                                            <div key={i} className="py-0.5">
                                                {log}
                                            </div>
                                        ))
                                    )}
                                </div>
                            </div>

                            <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                <h2 className={`mb-2 text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                    Raw initData
                                </h2>
                                <div
                                    className={`max-h-32 overflow-y-auto break-all rounded-xl p-3 font-mono text-xs ${isDark ? 'bg-gray-800 text-gray-300' : 'bg-gray-50 text-gray-600'}`}
                                    onClick={() => {
                                        if (initData) {
                                            navigator.clipboard.writeText(initData).catch(() => null);
                                            addLog('📋 initData copied to clipboard');
                                        }
                                    }}
                                >
                                    {initData || <span className="text-gray-400">No initData available (not in Telegram)</span>}
                                </div>
                                {initData && <p className={`mt-1 text-xs ${isDark ? 'text-gray-500' : 'text-gray-400'}`}>Tap to copy</p>}
                            </div>

                            <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                <h2 className={`mb-2 text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                    initDataUnsafe
                                </h2>
                                <pre
                                    className={`max-h-64 overflow-y-auto rounded-xl p-3 font-mono text-xs ${isDark ? 'bg-gray-800 text-gray-300' : 'bg-gray-50 text-gray-600'}`}
                                >
                                    {JSON.stringify(webApp?.initDataUnsafe ?? {}, null, 2)}
                                </pre>
                            </div>

                            <div className={`rounded-2xl p-4 ${isDark ? 'bg-[#2C2C2E]' : 'bg-white'}`}>
                                <h2 className={`mb-2 text-xs font-semibold uppercase tracking-wide ${isDark ? 'text-gray-400' : 'text-gray-500'}`}>
                                    Theme Params
                                </h2>
                                <pre
                                    className={`overflow-x-auto rounded-xl p-3 font-mono text-xs ${isDark ? 'bg-gray-800 text-gray-300' : 'bg-gray-50 text-gray-600'}`}
                                >
                                    {JSON.stringify(webApp?.themeParams ?? {}, null, 2)}
                                </pre>
                            </div>
                        </div>
                    )}
                </div>

                {/* Footer */}
                <div className={`px-4 py-3 text-center text-xs ${isDark ? 'text-gray-600' : 'text-gray-400'}`}>
                    Telegram Mini App Sandbox · Laravel + Inertia + React
                </div>
            </div>
        </>
    );
}
