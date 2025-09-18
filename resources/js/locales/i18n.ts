import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';
// import LanguageDetector from "i18next-browser-languagedetector";

// Import translation files
import en from '@/locales/en.json';
import mm from '@/locales/mm.json';

const resources = {
    en: { translation: en },
    mm: { translation: mm },
};

i18n
    // .use(LanguageDetector)
    .use(initReactI18next)
    .init({
        resources,
        fallbackLng: 'en',
        interpolation: { escapeValue: false },
        detection: {
            order: ['querystring', 'cookie', 'localStorage', 'navigator'],
            caches: ['localStorage', 'cookie'],
        },
    });

export default i18n;
