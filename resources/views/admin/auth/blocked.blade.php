<x-admin::auth-shell title="Access paused">
    <div class="flex size-14 items-center justify-center rounded-full bg-red-50 text-danger">
        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
    </div>
    <h1 class="mt-5 font-display text-4xl text-navy">Sign-in paused</h1>
    <p class="mt-3 text-slate-600">There have been too many failed sign-in attempts from your connection, so sign-in is switched off for it for a while.</p>
    <p class="mt-3 text-slate-600">Wait an hour and try again. If you are a member of staff and need to sign in now, ask another administrator to remove the block in the Security tab.</p>
    <p class="mt-10 border-t border-slate-200 pt-5 text-sm text-slate-500"><a href="/" class="font-medium text-brand hover:underline">&larr; Back to the website</a></p>
</x-admin::auth-shell>
