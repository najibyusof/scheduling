/**
 * @license Copyright (c) 2003-2017, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see LICENSE.md or http://ckeditor.com/license
 */

CKEDITOR.editorConfig = function( config ) {
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
	    
	CKEDITOR.config.allowedContent = true; // don't filter my data

	config.height = "400px";

	config.removeButtons = 'Save,About';
	config.removePlugins = 'newpage, forms';
	config.extraPlugins = 'wenzgmap';
};