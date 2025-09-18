/* global wp */
;(function($,wp) {
	"use strict";

	var wpThemeCore = {

		/**
		* Initialize the events
		*
		* @return {void}
		*/
		initialize: function() {
			self = this;

			// this.base.message("OK");

            // Click event handler
			// $( 'body' ).on( 'click', 'button.button-primary', this.base.functionName() );

			// ====================================================
			// ElementorJS
			// ====================================================
			// Make sure you run this code under Theme Core.
			$( window ).on( 'elementor/frontend/init', function() {
				elementorFrontend.hooks.addAction( 'frontend/element_ready/theme-core.default', this.base.themeCore );
			});
		},

		base : {
			/**
		 	 * @param $scope The Widget wrapper element as a jQuery element
			 * @param $ The jQuery alias
			 */ 
			themeCore: function($scope, $) {
				console.log( $scope );
			},
            message: function(text) {
				alert(text);
			},
		},
	};

	$(function() {
		wpThemeCore.initialize();
	});

})(jQuery);