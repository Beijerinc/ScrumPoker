import { Controller } from '@hotwired/stimulus';
import { getRoomCode, post } from '../app.js';

export default class extends Controller {
    static targets = [ 'startButton', 'stopButton', 'spinner', 'timerNumber' ];

    connect() {
		this.lastStoppedAt = Date.now() - 60000;
    }

	async disconnect() {
		await this.stop();
	}

    async start() {
        if (this.timer) {
            return;
        }

        this.timeRemaining = 5;
		this.tick();
    }

	async stop() {
		this.lastStoppedAt = Date.now();
		this.stopInternal();

		await post(`/api/room/${getRoomCode()}/broadcast-timer`, { timeRemaining: null, isInterrupted: true, });
	}

	async stopInternal() {
        if (this.timer) {
            clearTimeout(this.timer);
			this.timer = null;
        }
	}

	async tick() {
		console.log(Date.now() - this.lastStoppedAt);
		const shouldAbort = Date.now() - this.lastStoppedAt <= 2000;

		this.stopInternal();

		// This is an added safety measure against the timer running away. It can happen that stopping the timer and the tick
		// happens so close together that it keeps on ticking. This helps reduce the window considerably. It's still possible
		// though.
		if (shouldAbort) {
			return;
		}

		await post(`/api/room/${getRoomCode()}/broadcast-timer`, { timeRemaining: this.timeRemaining || null, isInterrupted: false, });

		if (this.timeRemaining > 0) {
	        this.timer = setTimeout(async () => this.tick(), 1000);
		}

		this.timeRemaining--;
	}
}