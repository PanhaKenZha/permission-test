module.exports = {
    purge: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './resources/js/**/*.vue',
    ],
    darkMode: false,
    theme: {
        extend: {},
    },
    variants: {
        extend: {},
    },
    plugins: [],
    corePlugins: {
        // Preserve the existing Bootstrap/Metronic base styles.
        preflight: false,
    },
};
