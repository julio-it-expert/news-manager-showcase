/**
 * Multi-Slider Module (JS Architecture Sample)
 * Focus: ES6 Class Isolation preventing state bleed across multiple instances
 */

'use strict';

class NewsSlider {
    /**
     * @param {HTMLElement} containerElement Root DOM node for slider instance
     * @param {Object} options Configuration settings
     */
    constructor(containerElement, options = {}) {
        if (!containerElement) return;

        this.container = containerElement;
        this.track = this.container.querySelector('.slider-track');
        this.slides = Array.from(this.container.querySelectorAll('.slider-slide'));
        this.prevBtn = this.container.querySelector('.slider-prev');
        this.nextBtn = this.container.querySelector('.slider-next');

        this.currentIndex = 0;
        this.autoPlayInterval = options.autoPlayInterval || 5000;
        this.timer = null;

        this.init();
    }

    init() {
        if (this.slides.length <= 1) return;

        this.bindEvents();
        this.startAutoPlay();
    }

    bindEvents() {
        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', () => {
                this.prev();
                this.resetAutoPlay();
            });
        }

        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', () => {
                this.next();
                this.resetAutoPlay();
            });
        }
    }

    goTo(index) {
        if (index < 0) {
            this.currentIndex = this.slides.length - 1;
        } else if (index >= this.slides.length) {
            this.currentIndex = 0;
        } else {
            this.currentIndex = index;
        }

        const offset = -this.currentIndex * 100;
        this.track.style.transform = `translateX(${offset}%)`;
    }

    next() {
        this.goTo(this.currentIndex + 1);
    }

    prev() {
        this.goTo(this.currentIndex - 1);
    }

    startAutoPlay() {
        this.timer = setInterval(() => this.next(), this.autoPlayInterval);
    }

    resetAutoPlay() {
        clearInterval(this.timer);
        this.startAutoPlay();
    }
}

// Auto-initialize all sliders with independent state
document.addEventListener('DOMContentLoaded', () => {
    const sliders = document.querySelectorAll('.slider-container');
    sliders.forEach(sliderNode => new NewsSlider(sliderNode));
});