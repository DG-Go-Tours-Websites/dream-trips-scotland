{{--
    Inactivity warning and cover for the staff area (see resources/js/admin/idle-timeout.js and EnforceIdleTimeout).
    Put once in the admin layout; it shows nothing until the warning is due.
--}}
@php $settings = app(\App\Support\Security\SecuritySettings::class); @endphp
<div x-data="idleTimeout(@js([
        'timeout' => $settings->idleSeconds(),
        'warn' => min(\App\Support\Security\SecuritySettings::IDLE_WARNING_SECONDS, $settings->idleSeconds() - 1),
        'keepAliveUrl' => route('admin.session.keep-alive', absolute: false),
        'statusUrl' => route('admin.session.status', absolute: false),
        'loginUrl' => \App\Support\Security\LoginAddress::url(),
        'draftUrl' => route('admin.session.draft.store', absolute: false),
    ]))" x-cloak>
    <div x-show="open && !ended" class="fixed inset-0 z-[100] flex items-center justify-center bg-navy/70 p-4" role="presentation">
        <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl" role="alertdialog" aria-modal="true" aria-labelledby="idle-title" aria-describedby="idle-text"
             x-trap.noscroll="open && !ended" @keydown.escape.window="stay()">
            <h2 id="idle-title" class="text-xl font-bold text-navy">Are you still there?</h2>
            <p id="idle-text" class="mt-2 text-slate-700">
                For your security you will be signed out soon because there has been no activity.
                Changes you have not saved on this page are kept automatically as a draft. When you sign in again you will come back to this page with them restored, ready to review and save.
            </p>
            <p class="mt-2 rounded-md border border-green-300 bg-green-50 px-3 py-2 text-sm text-green-900" x-show="saved" x-cloak role="status">Your unsaved changes have been saved as a draft.</p>
            <p class="mt-4 text-center text-3xl font-bold tabular-nums text-navy" aria-hidden="true">
                <span x-text="Math.floor(left / 60)"></span>:<span x-text="String(left % 60).padStart(2, '0')"></span>
            </p>
            <p class="sr-only" role="status">You will be signed out in about <span x-text="Math.max(1, Math.round(left / 15) * 15)"></span> seconds unless you choose to stay signed in.</p>
            <div class="mt-5 flex flex-wrap justify-end gap-2">
                <form method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn">Sign out now</button>
                </form>
                <button type="button" class="btn btn-primary" x-ref="stay" @click="stay()" :disabled="busy">Stay signed in</button>
            </div>
        </div>
    </div>

    {{-- Time is up: hide whatever was on screen while the sign-in page loads. --}}
    <div x-show="ended" class="fixed inset-0 z-[110] flex items-center justify-center bg-navy p-4 text-center text-white" role="alert">
        <p class="text-lg font-semibold">You were signed out because you were inactive.<span x-show="saved" x-cloak> Your unsaved changes were saved as a draft.</span> Taking you to the sign-in page…</p>
    </div>
</div>
