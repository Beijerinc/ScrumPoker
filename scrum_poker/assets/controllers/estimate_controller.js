import { Controller } from '@hotwired/stimulus';
import { getComponent } from '@symfony/ux-live-component';
import { getUsername, getUserIcon, getRoomCode, post, showWarning, showError } from '../app.js';

export default class extends Controller {
    static targets = [ 'startButton', 'stopButton', 'spinner', 'timerNumber' ];

	async select(event) {
		const value = event.currentTarget.dataset.valueParam;

		const element = document.querySelector('#estimate-picker');
		const component = await getComponent(element);

		await component.action('selected', {
			value,
			username: getUsername(),
			userIcon: getUserIcon(),
		});
	}

	async selectConsensus(event) {
		const value = event.currentTarget.dataset.valueParam;

		const element = document.querySelector('#estimate-picker');
		const component = await getComponent(element);

		await component.action('selectedConsensus', {
			value
		});
	}
}