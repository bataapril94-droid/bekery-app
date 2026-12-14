import { createRoot } from 'react-dom/client';
import { BookingPage } from '@/pages/booking-page';
import { CakePage } from '@/pages/cake-page';
import { AdminCakeFormPage } from '@/pages/admin-cake-form-page';
import { AdminCakeListPage } from '@/pages/admin-cake-list-page';
import { DashboardPage } from '@/pages/dashboard-page';
import { AdminLoginPage, ForgotPasswordPage, LoginPage, RegisterPage, ResetPasswordPage } from '@/pages/auth-pages';
import { HomePage } from '@/pages/home-page';
import type {
    AdminCakeFormPageProps,
    AdminCakeListPageProps,
    AuthPageProps,
    BookingPageProps,
    CakePageProps,
    DashboardPageProps,
    HomePageProps,
    ResetPasswordPageProps,
} from '@/types';

const mountNode = document.getElementById('app');
const propsNode = document.getElementById('page-props');

if (!(mountNode instanceof HTMLElement) || !(propsNode instanceof HTMLScriptElement)) {
    throw new Error('The customer page mount or page data is missing.');
}

const page = mountNode.dataset.page;
const pageProps = JSON.parse(propsNode.textContent ?? '{}');
const root = createRoot(mountNode);

switch (page) {
    case 'home':
        root.render(<HomePage {...(pageProps as HomePageProps)} />);
        break;
    case 'cake':
        root.render(<CakePage {...(pageProps as CakePageProps)} />);
        break;
    case 'booking':
        root.render(<BookingPage {...(pageProps as BookingPageProps)} />);
        break;
    case 'login':
        root.render(<LoginPage {...(pageProps as AuthPageProps)} />);
        break;
    case 'admin-login':
        root.render(<AdminLoginPage {...(pageProps as AuthPageProps)} />);
        break;
    case 'register':
        root.render(<RegisterPage {...(pageProps as AuthPageProps)} />);
        break;
    case 'forgot-password':
        root.render(<ForgotPasswordPage {...(pageProps as AuthPageProps)} />);
        break;
    case 'reset-password':
        root.render(<ResetPasswordPage {...(pageProps as ResetPasswordPageProps)} />);
        break;
    case 'dashboard':
        root.render(<DashboardPage {...(pageProps as DashboardPageProps)} />);
        break;
    case 'admin-cakes':
        root.render(<AdminCakeListPage {...(pageProps as AdminCakeListPageProps)} />);
        break;
    case 'admin-cake-form':
        root.render(<AdminCakeFormPage {...(pageProps as AdminCakeFormPageProps)} />);
        break;
    default:
        throw new Error(`Unknown React page: ${page ?? '(missing)'}`);
}
