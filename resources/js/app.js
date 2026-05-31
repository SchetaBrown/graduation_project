import "../css/app.css";
import { createApp, h } from "vue";
import { createInertiaApp, Link } from "@inertiajs/vue3";
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";
import { ZiggyVue } from "ziggy-js";
import { InertiaProgress } from "@inertiajs/progress";
import Pagination from './components/other/Pagination.vue'
import Status from './components/other/StatusBadge.vue'

const appName = import.meta.env.VITE_APP_NAME || "Портал для олимпиад";

InertiaProgress.init();

createInertiaApp({
    title: (title) => {
        return title ? `${title} - ${appName}` : appName;
    },
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob("./pages/**/*.vue"),
        ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .component("Link", Link)
            .component('Pagination', Pagination)
            .component('Status', Status)
            .mount(el);
    },
    progress: {
        color: "#4F46E5", // Индиго цвет
        showSpinner: true,
    },
});
