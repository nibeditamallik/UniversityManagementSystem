import { initializeApp } from "https://www.gstatic.com/firebasejs/13.4.0/firebase-app.js";
import { getAuth } from "https://www.gstatic.com/firebasejs/13.4.0/firebase-auth.js";

const firebaseConfig = {
    apiKey: "AIzaSyAlFdsBgI1Q0oh17KCwREUCB0mRLeevkpw",
    authDomain: "university-management-sy-155fa.firebaseapp.com",
    projectId: "university-management-sy-155fa",
    storageBucket: "university-management-sy-155fa.firebasestorage.app",
    messagingSenderId: "600109073508",
    appId: "1:600109073508:web:3816622f7fb86bf5784b71"
};

const app = initializeApp(firebaseConfig);
export const auth = getAuth(app);