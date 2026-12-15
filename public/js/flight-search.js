const TAB_ACTIVE = 'py-2 rounded-lg bg-white text-slate-900 shadow-sm transition';
const TAB_IDLE = 'py-2 rounded-lg text-slate-600 transition';
const BUTTON_ACTIVE = 'px-4 py-2 rounded-xl text-sm font-semibold bg-red-600 text-white transition';
const BUTTON_IDLE = 'px-4 py-2 rounded-xl text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition';

function swapCities() {
    const origin = document.getElementById('origin');
    const destination = document.getElementById('destination');
    [origin.value, destination.value] = [destination.value, origin.value];
}

function switchSection(section) {
    document.getElementById('section-landing')?.classList.toggle('hidden', section !== 'landing');
    document.getElementById('section-auth')?.classList.toggle('hidden', section !== 'auth');

    const landingButton = document.getElementById('btn-landing');
    const authButton = document.getElementById('btn-auth');

    if (landingButton && authButton) {
        landingButton.className = section === 'landing' ? BUTTON_ACTIVE : BUTTON_IDLE;
        authButton.className = section === 'auth' ? BUTTON_ACTIVE : BUTTON_IDLE;
    }
}

function switchAuthMode(mode) {
    document.getElementById('form-login')?.classList.toggle('hidden', mode !== 'login');
    document.getElementById('form-register')?.classList.toggle('hidden', mode !== 'register');

    const loginTab = document.getElementById('auth-tab-login');
    const registerTab = document.getElementById('auth-tab-register');

    if (loginTab && registerTab) {
        loginTab.className = mode === 'login' ? TAB_ACTIVE : TAB_IDLE;
        registerTab.className = mode === 'register' ? TAB_ACTIVE : TAB_IDLE;
    }
}
