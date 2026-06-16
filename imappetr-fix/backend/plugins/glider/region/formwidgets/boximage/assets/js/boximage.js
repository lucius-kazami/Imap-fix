/*
 * ImageBox plugin
 */

+function ($) { "use strict";
    var Base = $.oc.foundation.base,
        BaseProto = Base.prototype

    var ImageBox = function (element, options) {
        this.$el = $(element)
        this.options = options || {}

        $.oc.foundation.controlUtils.markDisposable(element)
        Base.call(this)
        this.init()
    }

    ImageBox.prototype = Object.create(BaseProto)
    ImageBox.prototype.constructor = ImageBox

    ImageBox.prototype.init = function() {
        if (this.options.isMulti === null) {
            this.options.isMulti = this.$el.hasClass('is-multi')
        }

        if (this.options.isPreview === null) {
            this.options.isPreview = this.$el.hasClass('is-preview')
        }

        if (this.options.isImage === null) {
            this.options.isImage = this.$el.hasClass('is-image')
        }

        this.$el.one('dispose-control', this.proxy(this.dispose))

        if (this.options.thumbnailWidth > 0) {
            this.$el.css('maxWidth', this.options.thumbnailWidth + 'px')
        }

        else if (this.options.thumbnailHeight > 0) {
            this.$el.css('maxHeight', this.options.thumbnailHeight + 'px')
        }

        // Stop here for preview mode
        if (this.options.isPreview) {
            return
        }

        this.$el.on('click', '.find-button', this.proxy(this.onClickFindButton))
        this.$el.on('click', '.find-remove-button', this.proxy(this.onClickRemoveButton))

        this.$el.on('click', '.icon-container', this.proxy(this.onClickSuccessObject))

        this.$findValue = $('[data-find-value]', this.$el)
        this.$findValueAlt = $('[data-find-value-alt]', this.$el)
    }

    ImageBox.prototype.dispose = function() {
        this.$el.off('click', '.find-button', this.proxy(this.onClickFindButton))
        this.$el.off('click', '.find-remove-button', this.proxy(this.onClickRemoveButton))
        this.$el.off('click', '.icon-container', this.proxy(this.onClickSuccessObject))
        this.$el.off('dispose-control', this.proxy(this.dispose))
        this.$el.removeData('oc.imageBox')

        this.$findValue = null
        this.$findValueAlt = null
        this.$el = null

        // In some cases options could contain callbacks,
        // so it's better to clean them up too.
        this.options = null

        BaseProto.dispose.call(this)
    }

    ImageBox.prototype.onClickSuccessObject = function(ev) {
        var self = this
        var $target = $(ev.target).closest('.icon-container')

        if (!this.options.configHandler) {
            window.open($target.data('path'))
            return
        }

        $target.popup({
            handler: this.options.configHandler,
            extraData: {
                imageSrc: $('[data-find-image]', self.$el).attr('src'),
                alt: $('[data-find-value-alt]', self.$el).val(),
            }
        })

        $target.one('popupComplete', function(event, element, modal){

            modal.one('ajaxDone', 'button[type=submit]', function(e, context, data) {
                if (data.alt) {
                    $('[data-find-value-alt]', self.$el).val(data.alt)
                    $('[data-find-file-name]', self.$el).text(data.alt)
                }
            })
        })
    }

    ImageBox.prototype.onClickRemoveButton = function() {
        this.$findValue.val('')
        this.$findValueAlt.val('')
        this.evalIsPopulated()
    }

    ImageBox.prototype.onClickFindButton = function() {
        var self = this

        new $.oc.mediaManager.popup({
            alias: 'ocmediamanager',
            cropAndInsertButton: true,
            onInsert: function(items) {
                if (!items.length) {
                    alert('Please select image(s) to insert.')
                    return
                }

                if (items.length > 1) {
                    alert('Please select a single item.')
                    return
                }

                var path, publicUrl
                for (var i=0, len=items.length; i<len; i++) {
                    path = items[i].path
                    publicUrl = items[i].publicUrl
                }

                self.$findValue.val(publicUrl)

                if (self.options.isImage) {
                    $('[data-find-image]', self.$el).attr('src', publicUrl)
                }

                self.evalIsPopulated()

                this.hide()
            }
        })
    }

    ImageBox.prototype.evalIsPopulated = function() {
        var isPopulated = !!this.$findValue.val()
        this.$el.toggleClass('is-populated', isPopulated)
        var arr = this.$findValue.val().split('/');
        var v = arr[arr.length-1].split('.')[0];
        $('[data-find-file-name]', this.$el).text(v)
        $('[data-find-value-alt]', self.$el).val(v)
    }

    ImageBox.DEFAULTS = {
        isMulti: null,
        isPreview: null,
        isImage: null,
        configHandler: null,
    }

    // PLUGIN DEFINITION
    // ============================

    var old = $.fn.imageBox

    $.fn.imageBox = function(option) {
        var args = arguments;

        return this.each(function() {
            var $this   = $(this)
            var data    = $this.data('oc.imageBox')
            var options = $.extend({}, ImageBox.DEFAULTS, $this.data(), typeof option == 'object' && option)
            if (!data) $this.data('oc.imageBox', (data = new ImageBox(this, options)))
            if (typeof option == 'string') data[option].apply(data, args)
        })
    }

    $.fn.imageBox.Constructor = ImageBox

    $.fn.imageBox.noConflict = function() {
        $.fn.imageBox = old
        return this
    }

    $(document).render(function() {
        $('[data-control="imagebox"]').imageBox()
    })

}(window.jQuery);
