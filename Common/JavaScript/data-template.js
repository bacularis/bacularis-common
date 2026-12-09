/* Data loading shared by Bacularis web data portlets.
 * OnPortletDataLoad accepts a section element and an optional initial flag.
 */
const oBacularisPortletData = {
	eventName: 'OnPortletDataLoad',
	attrs: {
		loader_id: 'data-portlet-loader-id',
		loader_func: 'data-portlet-loader-func',
		error_id: 'data-portlet-error-id',
		error_func: 'data-portlet-error-func'
	},

	get_func: function(name) {
		if (!name || !/^[A-Za-z_$][\w$]*$/.test(name)) {
			return null;
		}
		const func = window[name];
		return typeof func === 'function' ? func : null;
	},

	attach: function(config, dispatch) {
		const root = document.getElementById(config.id);
		if (!root || root.bacularisPortletData) {
			return;
		}

		const instance = {
			ids: {
				container: config.id,
				loader: root.getAttribute(this.attrs.loader_id),
				error: root.getAttribute(this.attrs.error_id)
			},
			funcs: {
				loader: root.getAttribute(this.attrs.loader_func),
				error: root.getAttribute(this.attrs.error_func)
			},
			started: false,
			loading: false,
			reload_pending: false,
			failed: false,
			timer: null,
			show_loader: function(show) {
				const func = oBacularisPortletData.get_func(this.funcs.loader);
				if (func) {
					try {
						func(show);
						return;
					} catch (e) {
						console.error(e);
					}
				}
				const loader = this.ids.loader ? document.getElementById(this.ids.loader) : null;
				if (loader) {
					loader.style.display = show ? '' : 'none';
				}
			},
			show_error: function(message) {
				const text = message || config.errorText;
				const func = oBacularisPortletData.get_func(this.funcs.error);
				if (func) {
					try {
						func(text);
						return;
					} catch (e) {
						console.error(e);
					}
				}
				const error = this.ids.error ? document.getElementById(this.ids.error) : null;
				if (error) {
					error.textContent = text;
					error.style.display = '';
				} else {
					console.error(text);
				}
			},
			clear_error: function() {
				const error = this.ids.error ? document.getElementById(this.ids.error) : null;
				if (error) {
					error.textContent = '';
					error.style.display = 'none';
				}
			},
			set_timer: function() {
				if (!config.autoRefresh || this.timer !== null) {
					return;
				}
				this.timer = setInterval(() => {
					if (!root.isConnected) {
						this.remove();
						return;
					}
					this.load(false);
				}, config.interval * 1000);
			},
			remove: function() {
				if (this.timer !== null) {
					clearInterval(this.timer);
					this.timer = null;
				}
				document.removeEventListener(oBacularisPortletData.eventName, handler);
			},
			load: function(initial) {
				if ((initial && this.started) || this.loading || !root.isConnected || !$(root).is(':visible')) {
					return;
				}
				this.started = true;
				this.loading = true;
				this.failed = false;
				root.setAttribute('aria-busy', 'true');
				this.clear_error();
				this.show_loader(true);
				try {
					dispatch();
				} catch (e) {
					this.fail();
				}
				this.set_timer();
			},
			load_after_current: function() {
				if (this.loading) {
					this.reload_pending = true;
					return;
				}
				this.load(false);
			},
			complete: function() {
				if (!this.loading) {
					return;
				}
				this.loading = false;
				root.setAttribute('aria-busy', 'false');
				this.show_loader(false);
				if (this.reload_pending) {
					this.reload_pending = false;
					Promise.resolve().then(() => this.load(false));
				}
			},
			fail: function() {
				if (this.failed) {
					return;
				}
				this.failed = true;
				try {
					this.show_error();
				} finally {
					this.complete();
				}
			}
		};
		root.bacularisPortletData = instance;
		const handler = function(event) {
			if (!root.isConnected) {
				instance.remove();
				return;
			}
			const detail = event.detail || {};
			if (!detail.section || detail.section.contains(root)) {
				instance.load(Boolean(detail.initial));
			}
		};
		document.addEventListener(this.eventName, handler);
		if (config.autoLoad) {
			instance.load(true);
		}
	},

	load: function(id) {
		const root = document.getElementById(id);
		if (root && root.bacularisPortletData) {
			root.bacularisPortletData.load(false);
		}
	},
	load_after_current: function(id) {
		const root = document.getElementById(id);
		if (root && root.bacularisPortletData) {
			root.bacularisPortletData.load_after_current();
		}
	},

	complete: function(id) {
		const root = document.getElementById(id);
		if (root && root.bacularisPortletData) {
			root.bacularisPortletData.complete();
		}
	},

	error: function(id, message) {
		const root = document.getElementById(id);
		if (root && root.bacularisPortletData) {
			root.bacularisPortletData.show_error(message);
		}
	},

	fail: function(id) {
		const root = document.getElementById(id);
		if (root && root.bacularisPortletData) {
			root.bacularisPortletData.fail();
		}
	}
};

window.oBacularisPortletData = oBacularisPortletData;
