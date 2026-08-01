module.exports = {
    purge: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './resources/js/**/*.vue',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                brand: '#0ea5e9',
                'brand-dark': '#0284c7',
            },
        },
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
