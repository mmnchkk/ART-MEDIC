<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('ART-MEDIC')
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                'Клиника и персонал',
                'Управление услугами',
                'Маркетинг и пациенты',
            ])
            ->colors([
                'primary' => Color::hex('#773232'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString('
                    <style>
                        /* RichEditor Image Styling: Natural Word-like inline flow and reliable handle interaction */
                        .fi-fo-rich-editor .tiptap p:has(> [data-resize-container]) {
                            display: inline-block !important;
                            vertical-align: top !important;
                            margin: 4px 8px 4px 0 !important;
                            max-width: 100% !important;
                        }

                        .fi-fo-rich-editor .tiptap [data-resize-container] {
                            display: inline-flex !important;
                            vertical-align: top !important;
                            margin: 4px 8px 4px 0 !important;
                            max-width: 100% !important;
                            position: relative !important;
                        }

                        .fi-fo-rich-editor .tiptap [data-resize-wrapper] {
                            display: inline-block !important;
                            max-width: 100% !important;
                            position: relative !important;
                        }

                        .fi-fo-rich-editor .tiptap [data-resize-wrapper] img {
                            max-width: 100% !important;
                            height: auto !important;
                            object-fit: contain !important;
                            margin: 0 !important;
                            display: inline-block !important;
                            vertical-align: top !important;
                            border-radius: 8px !important;
                        }

                        /* Hide handles on inactive images to prevent overlap and cursor jamming */
                        .fi-fo-rich-editor .tiptap [data-resize-handle] {
                            opacity: 0 !important;
                            pointer-events: none !important;
                            transition: opacity 0.15s ease-in-out !important;
                        }

                        /* Only display handles when hovered, selected, or actively resizing */
                        .fi-fo-rich-editor .tiptap [data-resize-container]:hover [data-resize-handle],
                        .fi-fo-rich-editor .tiptap [data-resize-container].ProseMirror-selectednode [data-resize-handle],
                        .fi-fo-rich-editor .tiptap [data-resize-container][data-resize-state="true"] [data-resize-handle] {
                            opacity: 1 !important;
                            pointer-events: auto !important;
                        }

                        /* Prevent text selection and unwanted drag behavior while resizing */
                        body:has([data-resize-state="true"]),
                        body:has([data-resize-state="true"]) * {
                            user-select: none !important;
                            -webkit-user-select: none !important;
                        }
                    </style>
                ')
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString('
                    <script>
                        document.addEventListener("DOMContentLoaded", function () {
                            // Prevent HTML5 native ghost drag from hijacking the mouse during resize
                            document.addEventListener("dragstart", function (e) {
                                if (e.target.closest("[data-resize-handle]") || document.querySelector("[data-resize-state=\"true\"]")) {
                                    e.preventDefault();
                                    return false;
                                }
                            }, true);

                            // Global safety net: always release active resize if mouseup/pointerup occurs or window loses focus
                            function releaseStuckResizes() {
                                const active = document.querySelectorAll("[data-resize-state=\"true\"]");
                                if (active.length > 0) {
                                    document.dispatchEvent(new MouseEvent("mouseup", {
                                        bubbles: true,
                                        cancelable: true,
                                        view: window
                                    }));
                                    setTimeout(function () {
                                        active.forEach(function (el) {
                                            el.dataset.resizeState = "false";
                                        });
                                    }, 30);
                                }
                            }

                            window.addEventListener("mouseup", releaseStuckResizes, true);
                            window.addEventListener("pointerup", releaseStuckResizes, true);
                            window.addEventListener("pointercancel", releaseStuckResizes, true);
                            window.addEventListener("blur", releaseStuckResizes);
                            window.addEventListener("keydown", function (e) {
                                if (e.key === "Escape") {
                                    releaseStuckResizes();
                                }
                            });

                            // Force-clear FilePond queue and errors immediately when trash hintAction is clicked
                            document.addEventListener("click", function (e) {
                                const clearBtn = e.target.closest("[data-clear-file-upload=\"true\"]");
                                if (!clearBtn) {
                                    return;
                                }

                                const field = clearBtn.closest(".fi-fo-field") || clearBtn.parentElement;
                                const uploadEl = field ? field.querySelector(".fi-fo-file-upload") : null;
                                if (!uploadEl || typeof window.Alpine === "undefined") {
                                    return;
                                }

                                try {
                                    const comp = window.Alpine.$data(uploadEl);
                                    if (!comp) {
                                        return;
                                    }
                                    comp.error = null;
                                    if (comp.pond) {
                                        comp.pond.removeFiles();
                                    }
                                } catch (_) {
                                    // Server-side hintAction will still clear Livewire state
                                }
                            }, true);
                        });
                    </script>
                ')
            );
    }
}
