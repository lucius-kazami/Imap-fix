process.env.VUE_APP_BACK_URL = process.env.VUE_APP_BACK_URL || 'http://127.0.0.1:12001/'
module.exports = {
    devServer: {
        host: '0.0.0.0',
        port: 8080,
        allowedHosts: 'all',
        client: {
            webSocketURL: 'ws://127.0.0.1:12002/ws',
        },
    },
    configureWebpack: {
        resolve: {
            fallback: {
                "os": require.resolve("os-browserify/browser"),
            },
        },
    },
}