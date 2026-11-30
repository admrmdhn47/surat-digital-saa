import { initLetterIntro } from './letter/intro';
import { initLetterNavigation } from './letter/navigation';
import { initLetterAudio } from './letter/audio';
import { initLetterTypewriter } from './letter/typewriter';

document.addEventListener('DOMContentLoaded', () => {
    initLetterIntro();
    initLetterNavigation();
    initLetterAudio();
    initLetterTypewriter();
});
