<style>
    .custom-btn {
        background-color: #D689FF !important;
        border-color: #D689FF !important;
        color: white !important;
    }

    .custom-btn:hover {
        background-color: #c176e6 !important; /* slightly darker for hover effect */
    }

    .custom-btn:focus,
    .custom-btn:active {
        background-color: #b066d1 !important; /* darker for focus/active */
        ring-color: #D689FF !important;
    }
</style>

<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 rounded-md font-semibold text-xs uppercase tracking-widest transition ease-in-out duration-150 custom-btn']) }}>
    {{ $slot }}
</button>