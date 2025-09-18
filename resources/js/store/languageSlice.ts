import { createSlice, PayloadAction } from "@reduxjs/toolkit";

// Define the initial state
interface LanguageState {
    lang: string;
}

const initialState: LanguageState = {
    lang: localStorage.getItem("language") || "en", // Load from localStorage
};

const languageSlice = createSlice({
    name: "language",
    initialState,
    reducers: {
        setLanguage: (state, action: PayloadAction<string>) => {
            state.lang = action.payload;
            localStorage.setItem("language", action.payload); // Persist language
        },
    },
});

export const { setLanguage } = languageSlice.actions;
export default languageSlice.reducer;
