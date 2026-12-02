// Языки интерфейса Jodit. Подменяет jodit/esm/languages.js (alias в webpack.config.js): там все 27 языков, лишние ~200 КБ.
// Нужен ещё язык - добавьте его сюда из node_modules/jodit/esm/langs/ (имена как там: de, fr, ua, zh_cn...)
import en from 'jodit/esm/langs/en.js';
import ru from 'jodit/esm/langs/ru.js';

export default { en, ru };
