import './bootstrap';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import collapse from '@alpinejs/collapse';
import persist from '@alpinejs/persist';

import dropdown from './alpine/dropdown';
import modal from './alpine/modal';
import toast from './alpine/toast';
import tabs from './alpine/tabs';
import table from './alpine/table';
import kanban from './alpine/kanban';
import calendar from './alpine/calendar';
import reviewEditor from './alpine/reviewEditor';
import phoneMask from './alpine/phoneMask';
import chart from './alpine/chart';
import roleSwitcher from './alpine/roleSwitcher';
import reveal from './alpine/reveal';

window.Alpine = Alpine;

Alpine.plugin(focus);
Alpine.plugin(collapse);
Alpine.plugin(persist);

Alpine.data('dropdown', dropdown);
Alpine.data('modal', modal);
Alpine.data('toast', toast);
Alpine.data('tabs', tabs);
Alpine.data('table', table);
Alpine.data('kanban', kanban);
Alpine.data('calendar', calendar);
Alpine.data('reviewEditor', reviewEditor);
Alpine.data('phoneMask', phoneMask);
Alpine.data('chart', chart);
Alpine.data('roleSwitcher', roleSwitcher);
Alpine.data('reveal', reveal);

Alpine.start();