import { Controller } from '@hotwired/stimulus';
import { getRoomCode, post } from '../app.js';

export default class extends Controller {
    static targets = [ 'startButton', 'stopButton', 'spinner', 'timerNumber' ];

    connect() {
    }

	disconnect() {
		this.stop(true);
	}

    async start() {
        if (this.timer) {
            return;
        }

        this.timeRemaining = 5;
		this.tick();
    }

	async stop(shouldBroadcast = true) {
        if (this.timer) {
            clearTimeout(this.timer);
			this.timer = null;
        }

		if (shouldBroadcast) {
			await post(`/api/room/${getRoomCode()}/broadcast-timer`, { timeRemaining: null, });
		}
    }

	async tick() {
		this.stop(false);

		await post(`/api/room/${getRoomCode()}/broadcast-timer`, { timeRemaining: this.timeRemaining || null, });

		if (this.timeRemaining > 0) {
	        this.timer = setTimeout(async () => this.tick(), 1000);
		}

		this.timeRemaining--;
	}
}