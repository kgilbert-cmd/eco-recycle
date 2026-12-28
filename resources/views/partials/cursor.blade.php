<style>
    html, body, * {
        cursor: url("{{ asset('images/cursor-beno-32.png') }}?v=4") 4 2, auto !important;
    }

    a, a *, button, button *, [role="button"], select, .cursor-pointer,
    input[type="submit"], input[type="button"], input[type="checkbox"], input[type="radio"], input[type="range"] {
        cursor: url("{{ asset('images/cursor-beno-32.png') }}?v=4") 4 2, pointer !important;
    }

    input[type="text"], input[type="email"], input[type="password"], input[type="number"], textarea {
        cursor: text !important;
    }
</style>