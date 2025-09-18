import { configureStore } from "@reduxjs/toolkit";
import languageReducer from "@/store/languageSlice";

export const store = configureStore({
    reducer: {
        language: languageReducer,
    },
});

// Infer RootState and AppDispatch types
export type RootState = ReturnType<typeof store.getState>;
export type AppDispatch = typeof store.dispatch;
