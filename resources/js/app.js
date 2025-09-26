// عناصر التحكم
const themeBtn = document.getElementById("theme-btn");
const langBtn = document.getElementById("lang-btn");

// ===== Dark/Light Mode =====
function setTheme(theme) {
    if (theme === "dark") {
        document.body.classList.add("dark");
        themeBtn.textContent = "☀️";
    } else {
        document.body.classList.remove("dark");
        themeBtn.textContent = "🌙";
    }
    localStorage.setItem("theme", theme);
}

if (themeBtn) {
    themeBtn.addEventListener("click", () => {
        const newTheme = document.body.classList.contains("dark")
            ? "light"
            : "dark";
        setTheme(newTheme);
    });
}

// ===== Language Toggle =====
const translations = {
    en: {
        homeTitle: "Welcome to the App",
        homeDesc:
            "This app allows you to manage users easily, with a clean and responsive interface.",
        getStarted: "Get Started",
        usersTitle: "Users",
        home: "Home",
        name: "Name",
        email: "Email",
        actions: "Actions",
        edit: "Edit",
        delete: "Delete",
        save: "Save",
    },
    ar: {
        homeTitle: "مرحبًا بك في التطبيق",
        homeDesc:
            "يتيح لك هذا التطبيق إدارة المستخدمين بسهولة، مع واجهة نظيفة ومتجاوبة.",
        getStarted: "ابدأ الآن",
        usersTitle: "المستخدمون",
        home: "الرئيسية",
        name: "الاسم",
        email: "البريد الإلكتروني",
        actions: "الإجراءات",
        edit: "تعديل",
        delete: "حذف",
        save: "حفظ",
    },
};

let currentLang = localStorage.getItem("lang") || "en";

function updateTexts() {
    document.querySelectorAll("[data-translate]").forEach((el) => {
        const key = el.getAttribute("data-translate");
        if (translations[currentLang][key]) {
            el.textContent = translations[currentLang][key];
        }
    });
    if (langBtn) langBtn.textContent = currentLang.toUpperCase();
    document.documentElement.setAttribute(
        "dir",
        currentLang === "ar" ? "rtl" : "ltr"
    );
}

if (langBtn) {
    langBtn.addEventListener("click", () => {
        currentLang = currentLang === "en" ? "ar" : "en";
        localStorage.setItem("lang", currentLang);
        updateTexts();
    });
}

// ===== Users Edit/Delete inline =====
function setupUserActions() {
    document.querySelectorAll(".delete-btn").forEach((btn) => {
        btn.addEventListener("click", (e) => {
            e.target.closest("tr").remove();
        });
    });

    document.querySelectorAll(".edit-btn").forEach((btn) => {
        btn.addEventListener("click", (e) => {
            const row = e.target.closest("tr");
            const nameCell = row.querySelector(".user-name");
            const emailCell = row.querySelector(".user-email");

            const isEditing = nameCell.contentEditable === "true";

            if (isEditing) {
                // حفظ البيانات
                nameCell.contentEditable = "false";
                emailCell.contentEditable = "false";
                e.target.textContent = translations[currentLang]["edit"];
            } else {
                // دخول وضع التعديل
                nameCell.contentEditable = "true";
                emailCell.contentEditable = "true";
                nameCell.focus();
                e.target.textContent = translations[currentLang]["save"];
            }
        });
    });
}

// ===== Run on DOM Load =====
window.addEventListener("DOMContentLoaded", () => {
    // 1. Theme Load
    const savedTheme = localStorage.getItem("theme") || "light";
    setTheme(savedTheme);

    // 2. Language/Text Update
    updateTexts();

    // 3. User Actions Setup
    setupUserActions();
});
