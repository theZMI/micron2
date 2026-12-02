const path = require('path')
const webpack = require('webpack')
const CssExtractor = require('mini-css-extract-plugin')
const CssMinimizer = require('css-minimizer-webpack-plugin') // Minify css
const TerserWebpackPlugin = require('terser-webpack-plugin') // Minify js
const { BundleAnalyzerPlugin } = require('webpack-bundle-analyzer') // Analyze of compiled files

// jQuery 4 не отдаёт dist/jquery.js через exports, поэтому путь к файлу напрямую
const jqueryFile = path.resolve(__dirname, 'node_modules/jquery/dist/jquery.js')

const isProduction = process.env.NODE_ENV === 'production'
const isAnalyze = process.env.ANALYZE === '1' // Отчёт BundleAnalyzerPlugin: npm run analyze (или make analyze-assets)

const optimization = () => {
    if (!isProduction) {
        return {}
    }
    return {
        minimize: true,
        minimizer: [
            // svgo не разбирает SVG, закодированные Bootstrap-ом в url("data:...%3csvg...") - только шумит предупреждениями
            new CssMinimizer({ minimizerOptions: { preset: ['default', { svgo: false }] } }),
            new TerserWebpackPlugin(),
        ],
    }
}

// CSS извлекается в dist/app.css (MiniCssExtract). style-loader здесь не нужен: он вставляет стили через JS
// и с MiniCssExtract не сочетается - только добавлял свой код в app.js
const cssLoaders = extra => {
    const loaders = [
        {
            loader: CssExtractor.loader,
            options: {
                esModule: false,
            }
        },
        {
            loader: 'css-loader',
            options: {
                url: true
            }
        },
        {
            loader: 'postcss-loader',
            options: {
                postcssOptions: {
                    plugins: [
                        require('autoprefixer')
                    ]
                }
            }
        }
    ]
    if (extra) {
        loaders.push(extra)
    }
    return loaders
}

// Bootstrap 5 написан на @import и старых функциях Sass - Dart Sass сыплет сотнями предупреждений о будущей версии 3.0.
// Наш код на Bootstrap 5 вынужден делать так же (переменные Bootstrap переопределяются только через @import), поэтому глушим
const sassLoader = {
    loader: 'sass-loader',
    options: {
        sassOptions: {
            quietDeps: true,
            silenceDeprecations: ['import', 'global-builtin', 'color-functions', 'if-function'],
        },
    },
}

const babelOptions = preset => {
    const opts = {
        presets: [
            [
                '@babel/preset-env'
            ]
        ]
    }
    if (preset) {
        opts.presets.push(preset)
    }
    return opts
}

const jsLoaders = preset => {
    return [{
        loader: 'babel-loader',
        options: babelOptions(preset)
    }]
}

const plugins = () => {
    const plugins = [
        new CssExtractor({
            filename: `[name].css`,
            chunkFilename: `[name].css?v=[contenthash:8]`, // Стили файлов, которые грузятся по требованию (например, редактор Jodit)
        }),
        // Флаги сборки Vue (esm-bundler): Options API нужен (страницы пишут data/methods), devtools и подробности гидратации в проде - нет
        new webpack.DefinePlugin({
            __VUE_OPTIONS_API__: JSON.stringify(true),
            __VUE_PROD_DEVTOOLS__: JSON.stringify(false),
            __VUE_PROD_HYDRATION_MISMATCH_DETAILS__: JSON.stringify(false),
        }),
    ]
    if (isAnalyze) {
        plugins.push(new BundleAnalyzerPlugin()) // Поднимает сервер с отчётом и не завершается сам, поэтому только по флагу
    }
    return plugins
}

module.exports = {
    context: path.resolve(__dirname, '.'),
    entry: {
        app: ['./index.ts']
    },
    output: {
        path: path.resolve(__dirname, './dist'),
        filename: `[name].js`,
        chunkFilename: `[name].js?v=[contenthash:8]`, // Файлы, которые грузятся по требованию (например, highlight.js)
        publicPath: '/i/webpack/dist/',
        clean: true, // Перед сборкой очищает dist от старых файлов
    },
    plugins: plugins(),
    optimization: optimization(),
    // app.js и app.css - общая сборка на все страницы (jQuery, Bootstrap, Vue, иконки, шрифты), поэтому больше 244 КБ.
    // Предупреждение о размере появится, только если сборка разрастётся заметно сильнее нынешней
    performance: {
        maxAssetSize: 700 * 1024,
        maxEntrypointSize: 1200 * 1024,
    },
    resolve: {
        extensions: ['.ts', '.js', '.json', '.scss', '.less', '.css'],
        alias: {
            // Need duplicate into tsconfig.json for phpstorm's highlight
            '@root': path.resolve(__dirname, '..'),
            '@': path.resolve(__dirname, '../ts'),
            '@ts': path.resolve(__dirname, '../ts'),
            '@js': path.resolve(__dirname, '../js'),
            '@css': path.resolve(__dirname, '../css'),
            '@data': path.resolve(__dirname, '../data'),
            '@less': path.resolve(__dirname, '../less'),
            '@scss': path.resolve(__dirname, '../scss'),
            '@image': path.resolve(__dirname, '../image'),
            '@webpack': path.resolve(__dirname, '../webpack'),
            // jQuery 4 для import отдаёт отдельную ESM-сборку, а плагины берут его через require - получаются две копии,
            // и expose-loader (window.$) не срабатывает. Всем один файл:
            'jquery$': jqueryFile,
            // Vue со встроенным компилятором шаблонов: шаблоны пишутся прямо в HTML страницы (in-DOM), а не в .vue-файлах
            'vue$': 'vue/dist/vue.esm-bundler.js',
            // Визуальный редактор Jodit: из 27 языков интерфейса - только нужные (иначе +200 КБ к его файлу)
            [path.resolve(__dirname, 'node_modules/jodit/esm/languages.js')]: path.resolve(__dirname, 'src/HtmlEditorLanguages.js'),
        },
        roots: [__dirname, path.resolve(__dirname, '../..')],
    },
    module: {
        rules: [
            {
                test: /\.css$/,
                use: cssLoaders()
            },
            {
                test: /\.less$/,
                use: cssLoaders('less-loader')
            },
            {
                test: /\.s[ac]ss$/,
                use: cssLoaders(sassLoader)
            },
            {
                test: /\.js$/,
                exclude: /node_modules/,
                use: jsLoaders()
            },
            {
                test: /\.ts$/,
                exclude: /node_modules/,
                use: jsLoaders('@babel/preset-typescript')
            },
            {
                test: jqueryFile,
                loader: 'expose-loader',
                options: {
                    exposes: ['$', 'jQuery']
                }
            }
        ]
    }
}
