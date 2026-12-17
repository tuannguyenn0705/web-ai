import { initArticle } from './ui/article';
import {
    initCopyButtons,
    initCounters,
    initGlow,
    initMagnetic,
    initReveal,
    initSplitHeadlines,
    initTilt,
    initTypewriters,
    initWordRotators,
} from './ui/effects';
import { initDialogs, initHeader } from './ui/header';
import { initNeuralFields } from './ui/neural-field';

function boot() {
    initHeader();
    initDialogs();
    initSplitHeadlines();
    initReveal();
    initGlow();
    initTilt();
    initMagnetic();
    initCounters();
    initWordRotators();
    initTypewriters();
    initCopyButtons();
    initArticle();
    initNeuralFields();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
