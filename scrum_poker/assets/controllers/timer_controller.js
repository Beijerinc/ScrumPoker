import { Controller } from '@hotwired/stimulus';
import { getRoomCode, post } from '../app.js';

export default class extends Controller {
    static targets = [ 'startButton', 'stopButton', 'spinner', 'timerNumber' ];

    connect() {
    }

	disconnect() {
		this.stop();
	}

    async start() {
        if (this.timer) {
            return;
        }

        this.timeRemaining = 5;
		this.tick();
    }

	stop() {
        if (this.timer) {
            clearTimeout(this.timer);
			this.timer = null;
        }
    }

	async tick() {
		this.stop();
		this.startButtonTarget.style.visibility = this.timeRemaining ? 'hidden' : 'visible';
		this.stopButtonTarget.style.visibility = this.timeRemaining ? 'visible' : 'hidden';
		this.spinnerTarget.style.visibility = this.timeRemaining ? 'visible' : 'hidden';
		this.timerNumberTarget.style.visibility = this.timeRemaining ? 'visible' : 'hidden';
		this.timerNumberTarget.textContent = this.timeRemaining;

		await post(`/api/room/${getRoomCode()}/broadcast-timer`, { timeRemaining: this.timeRemaining || null, });

		if (this.timeRemaining > 0) {
	        this.timer = setTimeout(async () => this.tick(), 1000);
		}

		this.timeRemaining--;
	}
}