import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";
import bladeForms from "./vendor/distortedfusion/blade-forms/tailwind.config.preset";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./vendor/ddfsn/blade-components/resources/**/*.blade.php",
        "./vendor/distortedfusion/blade-forms/resources/**/*.blade.php",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
    presets: [bladeForms],
    darkMode: "class",
};
