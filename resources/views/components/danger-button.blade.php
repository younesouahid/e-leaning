<style>
    .custom-pink-btn {
        background-color: #FF6F91 !important;
        border-color: #FF6F91 !important;
        color: white !important;
    }

    .custom-pink-btn:hover {
        background-color: #e65c80 !important; /* slightly darker for hover */
    }

    .custom-pink-btn:active,
    .custom-pink-btn:focus {
        background-color: #cc5772 !important; /* darker for active/focus */
        ring-color: #FF6F91 !important;
    }
</style>

<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 rounded-md font-semibold text-xs uppercase tracking-widest transition ease-in-out duration-150 custom-pink-btn']) }}>
    {{ $slot }}
</button>
