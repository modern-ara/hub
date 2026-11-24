<script>

    // UX Elements
    burger = document.querySelector('#burger');

    function show_side_menu() {
        document.querySelector('#sidebar').classList.remove("hidden");
        document.querySelector('#sidebar').classList.add("flex");
        document.querySelector('#sidebar').classList.add("animate__slideInRight");
        document.querySelector('#userName').classList.add("invisible");
        document.querySelector('#userName').classList.add("shadow-2xl");
        document.querySelector('#over_layer').classList.remove("hidden");
        document.querySelector('#over_layer').classList.add("animate__slideInRight");
    }

    function hide_side_menu() {
        document.querySelector('#sidebar').classList.remove("animate__slideInRight");
        document.querySelector('#over_layer').classList.add("animate__slideOutRight");
        document.querySelector('#sidebar').classList.add("animate__slideOutRight");
        document.querySelector('#userName').classList.remove("invisible");
        document.querySelector('#userName').classList.remove("shadow-2xl");

        setTimeout(function () {
            document.querySelector('#sidebar').classList.remove("animate__slideOutRight");
            document.querySelector('#over_layer').classList.remove("animate__slideOutRight");
            document.querySelector('#sidebar').classList.add("hidden");
            document.querySelector('#over_layer').classList.add("hidden");
        }, 500);
        burger.checked = false;
    }

    document.querySelector('#burger').onchange = function () {
        if (document.querySelector('#burger').checked) {
            show_side_menu();
        } else {
            hide_side_menu();
        }
    }
</script>

<script>
    function saveScrollPosition() {
        let scrollPosition = window.scrollY;
        document.cookie = "scrollPosition=" + scrollPosition;
    }

    function restoreScrollPosition() {
        const scrollPosition = document.cookie.match(/scrollPosition=([^;]+)/)[1];
        if (scrollPosition && (document.location.href === document.location.origin + '/') || (document.location.href.indexOf('/cat') !== -1)) {
            setTimeout(function () {
                window.scrollTo(0, scrollPosition);
                document.cookie = "scrollPosition=; expires=Thu, 01 Jan 1970 00:00:00 GMT";
            }, 1);
        } else {
            window.scroll(0, 0);
        }
    }

    document.addEventListener("backbutton", (event) => {
        restoreScrollPosition();
    });

    window.addEventListener("popstate", (event) => {
        restoreScrollPosition();
    });

    if (isSafari && (document.location.href === document.location.origin + '/')) {
        restoreScrollPosition();
    }

    document.addEventListener('livewire:navigating', () => {
        window.scroll(0, 0);
    })

    document.addEventListener('livewire:navigated', () => {
        window.scroll(0, 0);
        document.querySelector('#burger').checked = false;
    });
</script>