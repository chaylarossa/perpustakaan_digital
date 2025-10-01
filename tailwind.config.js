/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    50: "#eef5ff",
                    100: "#d9e9ff",
                    200: "#bcd7ff",
                    300: "#8bbdff",
                    400: "#5598ff",
                    500: "#3073ff",
                    600: "#1f53f7",
                    700: "#1b41e3",
                    800: "#1d37b8",
                    900: "#1e3490",
                    950: "#152056",
                },
            },
        },
    },
    plugins: [
        // Using require() for the forms plugin
        require("@tailwindcss/forms"),
    ],
};
