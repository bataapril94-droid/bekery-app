import { createRoot } from 'react-dom/client';
import { BookingPage } from '@/pages/booking-page';
import { CakePage } from '@/pages/cake-page';
import { HomePage } from '@/pages/home-page';
import type { BookingPageProps, CakePageProps, HomePageProps } from '@/types';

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
    default:
        throw new Error(`Unknown customer page: ${page ?? '(missing)'}`);
}
