/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'priceUtils'
], function ($, utils) {
    'use strict';

    /**
     * The texts of an option value.
     *
     * @typedef {Object} OptionValueLabel
     * @property {String} [prefix]
     * @property {String} [suffix]
     */

    return function (widget) {
        $.widget('mage.priceOptions', widget, {
            /**
             * Adds the texts after Magento has set the titles and prices.
             *
             * @param {jQuery} options
             * @private
             */
            _applyOptionNodeFix: function (options) {
                const self = this;

                this._super(options);

                options.filter('select').each(function () {
                    const optionId = utils.findOptionId(this);

                    $(this).find('option').each(function () {
                        self._addTextsToEntry($(this), self._getValueLabel(optionId, this.value));
                    });
                });

                options.filter(':radio,:checkbox').each(function () {
                    self._addTextsToChoice(
                        $(this).parent().find('label.label'),
                        self._getValueLabel(utils.findOptionId(this), this.value)
                    );
                });
            },

            /**
             * Returns the texts of an option value.
             *
             * @param {String} optionId
             * @param {String} valueId
             *
             * @return {OptionValueLabel}
             * @private
             */
            _getValueLabel: function (optionId, valueId) {
                const optionConfig = this.options.optionConfig && this.options.optionConfig[optionId];

                return valueId && optionConfig && optionConfig[valueId] || {};
            },

            /**
             * Adds the texts to an entry of a drop-down.
             *
             * @param {jQuery} entry
             * @param {OptionValueLabel} valueLabel
             * @private
             */
            _addTextsToEntry: function (entry, valueLabel) {
                if (valueLabel.prefix || valueLabel.suffix) {
                    entry.text([valueLabel.prefix, entry.text().trim(), valueLabel.suffix].filter(Boolean).join(' '));
                }
            },

            /**
             * Adds the texts to the label of a radio button or a checkbox.
             *
             * @param {jQuery} label
             * @param {OptionValueLabel} valueLabel
             * @private
             */
            _addTextsToChoice: function (label, valueLabel) {
                const title = label.children('span').first(),
                    price = label.children('span.price-notice');

                if (valueLabel.prefix) {
                    title.before($('<span>', { class: 'prefix', text: valueLabel.prefix }), ' ');
                }

                if (valueLabel.suffix) {
                    (price.length > 0 ? price : title).after(' ', $('<span>', {
                        class: 'suffix',
                        text: valueLabel.suffix
                    }));
                }
            }
        });

        return $.mage.priceOptions;
    };
});
