/* https://github.com/DiemenDesign/summernote-image-attributes */
(function(factory) {
    if (typeof define === 'function' && define.amd) {
        define(['jquery'], factory);
    } else if (typeof module === 'object' && module.exports) {
        module.exports = factory(require('jquery'));
    } else {
        factory(window.jQuery);
    }
}(function($) {
    var readFileAsDataURL = function(file) {
        return $.Deferred(function(deferred) {
            $.extend(new FileReader(), {
                onload: function(e) {
                    var sDataURL = e.target.result;
                    deferred.resolve(sDataURL);
                },
                onerror: function() {
                    deferred.reject(this);
                }
            }).readAsDataURL(file);
        }).promise();
    };
    $.extend(true, $.summernote.lang, {
        'pt-BR': { /* Portuguese */
            imageAttributes: {
                dialogTitle: 'Atributos da Imagem',
                tooltip: 'Atributos da Imagem',
                tabImage: 'Imagem',
                src: 'Fonte',
                browse: 'Browse',
                title: 'Titulo',
                alt: 'Texto Alternativo',
                dimensions: 'Dimensões',
                tabAttributes: 'Atributos',
                class: 'Classes',
                style: 'Estilo',
                role: 'Papel',
                tabLink: 'Link',
                linkHref: 'URL',
                linkTarget: 'Destino',
                linkTargetInfo: '<strong>Opções: </strong>_blank, _self, _top, _parent',
                linkClass: 'Classes',
                linkStyle: 'Estilo',
                linkRel: 'Rel',
                linkRelInfo: '<strong>Opções: </strong>alternate, author, bookmark, help, license, next, nofollow, noreferrer, prefetch, prev, search, tag',
                linkRole: 'Role',
                tabUpload: 'Enviar',
                upload: 'Enviar',
                tabBrowse: 'Navegar',
                editBtn: 'OK'
            }
        }
    });
    $.extend($.summernote.options, {
        imageAttributes: {
            icon: '<i class="note-icon-pencil"/>',
            removeEmpty: true,
            disableUpload: false,
            imageFolder: ''
        }
    });
    $.extend($.summernote.plugins, {
        'imageAttributes': function(context) {
            var self = this,
                ui = $.summernote.ui,
                $note = context.layoutInfo.note,
                $editor = context.layoutInfo.editor,
                $editable = context.layoutInfo.editable,
                options = context.options,
                lang = options.langInfo,
                imageAttributesLimitation = '';
            if (options.maximumImageFileSize) {
                var unit = Math.floor(Math.log(options.maximumImageFileSize) / Math.log(1024));
                var readableSize = (options.maximumImageFileSize / Math.pow(1024, unit)).toFixed(2) * 1 + ' ' + ' KMGTP' [unit] + 'B';
                imageAttributesLimitation = '<small class="help-block note-help-block">' + lang.image.maximumFileSize + ' : ' + readableSize + '</small>';
            }
            if (!('_counter' in $.summernote.options.imageAttributes)) {
                $.summernote.options.imageAttributes._counter = 0;
            }
            context.memo('button.imageAttributes', function() {
                var button = ui.button({
                    contents: options.imageAttributes.icon,
                    container: "body",
                    tooltip: lang.imageAttributes.tooltip,
                    click: function() {
                        context.invoke('imageAttributes.show');
                    }
                });
                return button.render();
            });
            this.initialize = function() {
                var $container = options.dialogsInBody ? $(document.body) : $editor;
                $.summernote.options.imageAttributes._counter++;
                var i = $.summernote.options.imageAttributes._counter;
                
                var body = '<ul class="nav note-nav nav-tabs note-nav-tabs">' +
                    '<li class="nav-item note-nav-item"><a class="nav-link note-nav-link active" href="#note-imageAttributes-link-' + i + '" data-toggle="tab">' + lang.imageAttributes.tabLink + '</a></li>' +
                    '<li class="nav-item note-nav-item"><a class="nav-link note-nav-link" href="#note-imageAttributes-' + i + '" data-toggle="tab">' + lang.imageAttributes.tabImage + '</a></li>' +
                    '<li class="nav-item note-nav-item"><a class="nav-link note-nav-link" href="#note-imageAttributes-attributes-' + i + '" data-toggle="tab">' + lang.imageAttributes.tabAttributes + '</a></li>';

                if (options.imageAttributes.disableUpload == false) {
                    body += '<li class="nav-item note-nav-item"><a class="nav-link note-nav-link" href="#note-imageAttributes-upload-' + i + '" data-toggle="tab">' + lang.imageAttributes.tabUpload + '</a></li>';
                }

                body += '</ul>' +

                    '<div class="tab-content mt-4">' +

                    //Tab Atributos
                    '<div class="tab-pane note-tab-pane" id="note-imageAttributes-attributes-' + i + '">' +

                        '<div class="note-form-group form-group note-group-imageAttributes-class">' +
                            '<div class="input-group note-input-group col-12">' +
                                '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.class + '</span></div>' +
                                '<input class="note-imageAttributes-class form-control note-form-control note-input" type="text">' +
                            '</div>' +
                        '</div>' +

                        '<div class="note-form-group form-group note-group-imageAttributes-style">' +
                            '<div class="input-group note-input-group col-12">' +
                                '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.style + '</span></div>' +
                                '<input class="note-imageAttributes-style form-control note-form-control note-input" type="text">' +
                            '</div>' +
                        '</div>' +

                        '<div class="note-form-group form-group note-group-imageAttributes-role">' +
                            '<div class="input-group note-input-group col-12">' +
                                '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.role + '</span></div>' +
                                '<input class="note-imageAttributes-role form-control note-form-control note-input" type="text">' +
                            '</div>' +
                        '</div>' +

                    '</div>' +

                    //Tab Link
                    '<div class="tab-pane note-tab-pane fade in active show" id="note-imageAttributes-link-' + i + '">' +
                    
                        '<div class="note-form-group form-group note-group-imageAttributes-link-href">' +
                            '<div class="input-group note-input-group col-12">' +
                                '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.linkHref + '</span></div>' +
                                '<input class="note-imageAttributes-link-href form-control note-form-control note-input" type="text">' +
                            '</div>' +
                        '</div>' +

                        '<div class="note-form-group form-group note-group-imageAttributes-link-target">' +
                            '<div class="input-group note-input-group col-12">' +
                                '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.linkTarget + '</span></div>' +
                                '<input class="note-imageAttributes-link-target form-control note-form-control note-input" type="text">' +
                            '</div>' +
                            '<div class="text-center"><small class="help-block note-help-block">' + lang.imageAttributes.linkTargetInfo + '</small></div>' +
                        '</div>' +

                        '<div class="note-form-group form-group note-group-imageAttributes-link-class">' +
                            '<div class="input-group note-input-group col-12">' +
                                '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.linkClass + '</span></div>' +
                                '<input class="note-imageAttributes-link-class form-control note-form-control note-input" type="text">' +
                            '</div>' +
                        '</div>' +

                        '<div class="note-form-group form-group note-group-imageAttributes-link-style">' +
                            '<div class="input-group note-input-group col-12">' +
                                '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.linkStyle + '</span></div>' +
                                '<input class="note-imageAttributes-link-style form-control note-form-control note-input" type="text">' +
                            '</div>' +
                        '</div>' +

                        '<div class="note-form-group form-group note-group-imageAttributes-link-rel">' +
                            '<div class="input-group note-input-group col-12">' +
                                '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.linkRel + '</span></div>' +
                                '<input class="note-imageAttributes-link-rel form-control note-form-control note-input" type="text">' +
                            '</div>' +
                            '<div class="text-center px-2"><small class="help-block note-help-block">' + lang.imageAttributes.linkRelInfo + '</small></div>' +
                        '</div>' +

                        '<div class="note-form-group form-group note-group-imageAttributes-link-role">' +
                            '<div class="input-group note-input-group col-12">' +
                                '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.linkRole + '</span></div>' +
                                '<input class="note-imageAttributes-link-role form-control note-form-control note-input" type="text">' +
                            '</div>' +
                        '</div>' +

                    '</div>';

                if (options.imageAttributes.disableUpload == false) {
                    // Tab 4
                    body += '<div class="tab-pane note-tab-pane" id="note-imageAttributes-upload-' + i + '">' +
                                '<label class="control-label note-form-label col-xs-3">' + lang.imageAttributes.upload + '</label>' +
                                '<div class="input-group note-input-group col-12">' +
                                '<input class="note-imageAttributes-input form-control note-form-control note-input" type="file" name="files" accept="image/*" multiple="multiple">' + imageAttributesLimitation +
                            '</div>' +
                        '</div>';
                }

                //Tab Imagem
                body += '<div class="tab-pane note-tab-pane" id="note-imageAttributes-' + i + '">' +

                            '<div class="note-form-group form-group note-group-imageAttributes-url">' +
                                '<div class="input-group note-input-group col-12">' +
                                    '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.src + '</span></div>' +
                                    '<input class="note-imageAttributes-src form-control note-form-control note-input" type="text">' +
                                '</div>' +
                            '</div>' +

                            '<div class="note-form-group form-group note-group-imageAttributes-title">' +
                                '<div class="input-group note-input-group col-12">' +
                                    '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.title + '</span></div>' +
                                    '<input class="note-imageAttributes-title form-control note-form-control note-input" type="text">' +
                                '</div>' +
                            '</div>' +

                            '<div class="note-form-group form-group note-group-imageAttributes-alt">' +
                                '<div class="input-group note-input-group col-12">' +
                                    '<div class="input-group-prepend"><span class="input-group-text">' + lang.imageAttributes.alt + '</span></div>' +
                                    '<input class="note-imageAttributes-alt form-control note-form-control note-input" type="text">' +
                                '</div>' +
                            '</div>' +

                            '<label class="control-label note-form-label col-12 text-center">' + lang.imageAttributes.dimensions + '</label>' +

                            '<div class="note-form-group form-group note-group-imageAttributes-dimensions">' +
                                '<div class="input-group note-input-group col-12">' +
                                    '<input class="note-imageAttributes-width form-control note-form-control note-input" type="text">' +
                                    '<span class="input-group-addon note-input-group-addon mt-2">&nbsp;&nbsp;X&nbsp;&nbsp;</span>' +
                                    '<input class="note-imageAttributes-height form-control note-form-control note-input" type="text">' +
                                '</div>' +
                            '</div>' +

                        '</div>';

                body += '</div>';

                this.$dialog = ui.dialog({
                    title: lang.imageAttributes.dialogTitle,
                    body: body,
                    footer: '<button href="#" class="btn btn-primary note-btn note-btn-primary note-imageAttributes-btn">' + lang.imageAttributes.editBtn + '</button>'
                }).render().appendTo($container);
            };
            this.destroy = function() {
                ui.hideDialog(this.$dialog);
                this.$dialog.remove();
            };
            this.bindEnterKey = function($input, $btn) {
                $input.on('keypress', function(e) {
                    if (e.keyCode === 13) $btn.trigger('click');
                });
            };
            this.bindLabels = function() {
                self.$dialog.find('.form-control:first').focus().select();
                self.$dialog.find('label').on('click', function() {
                    $(this).parent().find('.form-control:first').focus();
                });
            };
            this.show = function() {
                var $img = $($editable.data('target'));
                var imgInfo = {
                    imgDom: $img,
                    title: $img.attr('title'),
                    src: $img.attr('src'),
                    alt: $img.attr('alt'),
                    width: $img.attr('width'),
                    height: $img.attr('height'),
                    role: $img.attr('role'),
                    class: $img.attr('class'),
                    style: $img.attr('style'),
                    imgLink: $($img).parent().is("a") ? $($img).parent() : null
                };
                this.showImageAttributesDialog(imgInfo).then(function(imgInfo) {
                    ui.hideDialog(self.$dialog);
                    var $img = imgInfo.imgDom;
                    if (options.imageAttributes.removeEmpty) {
                        if (imgInfo.alt) $img.attr('alt', imgInfo.alt);
                        else $img.removeAttr('alt');
                        if (imgInfo.width) $img.attr('width', imgInfo.width);
                        else $img.removeAttr('width');
                        if (imgInfo.height) $img.attr('height', imgInfo.height);
                        else $img.removeAttr('height');
                        if (imgInfo.title) $img.attr('title', imgInfo.title);
                        else $img.removeAttr('title');
                        if (imgInfo.src) $img.attr('src', imgInfo.src);
                        else $img.attr('src', '#');
                        if (imgInfo.class) $img.attr('class', imgInfo.class);
                        else $img.removeAttr('class');
                        if (imgInfo.style) $img.attr('style', imgInfo.style);
                        else $img.removeAttr('style');
                        if (imgInfo.role) $img.attr('role', imgInfo.role);
                        else $img.removeAttr('role');
                    } else {
                        if (imgInfo.src) $img.attr('src', imgInfo.src);
                        else $img.attr('src', '#');
                        $img.attr('alt', imgInfo.alt);
                        $img.attr('width', imgInfo.width);
                        $img.attr('height', imgInfo.height);
                        $img.attr('title', imgInfo.title);
                        $img.attr('class', imgInfo.class);
                        $img.attr('style', imgInfo.style);
                        $img.attr('role', imgInfo.role);
                    }
                    if ($img.parent().is("a")) $img.unwrap();
                    if (imgInfo.linkHref) {
                        var linkBody = '<a';
                        if (imgInfo.linkClass) linkBody += ' class="' + imgInfo.linkClass + '"';
                        if (imgInfo.linkStyle) linkBody += ' style="' + imgInfo.linkStyle + '"';
                        linkBody += ' href="' + imgInfo.linkHref + '" target="' + imgInfo.linkTarget + '"';
                        if (imgInfo.linkRel) linkBody += ' rel="' + imgInfo.linkRel + '"';
                        if (imgInfo.linkRole) linkBody += ' role="' + imgInfo.linkRole + '"';
                        linkBody += '></a>';
                        $img.wrap(linkBody);
                    }
                    $note.val(context.invoke('code'));
                    $note.change();
                });
            };
            this.showImageAttributesDialog = function(imgInfo) {
                return $.Deferred(function(deferred) {
                    var $imageTitle = self.$dialog.find('.note-imageAttributes-title'),
                        $imageInput = self.$dialog.find('.note-imageAttributes-input'),
                        $imageSrc = self.$dialog.find('.note-imageAttributes-src'),
                        $imageAlt = self.$dialog.find('.note-imageAttributes-alt'),
                        $imageWidth = self.$dialog.find('.note-imageAttributes-width'),
                        $imageHeight = self.$dialog.find('.note-imageAttributes-height'),
                        $imageClass = self.$dialog.find('.note-imageAttributes-class'),
                        $imageStyle = self.$dialog.find('.note-imageAttributes-style'),
                        $imageRole = self.$dialog.find('.note-imageAttributes-role'),
                        $linkHref = self.$dialog.find('.note-imageAttributes-link-href'),
                        $linkTarget = self.$dialog.find('.note-imageAttributes-link-target'),
                        $linkClass = self.$dialog.find('.note-imageAttributes-link-class'),
                        $linkStyle = self.$dialog.find('.note-imageAttributes-link-style'),
                        $linkRel = self.$dialog.find('.note-imageAttributes-link-rel'),
                        $linkRole = self.$dialog.find('.note-imageAttributes-link-role'),
                        $editBtn = self.$dialog.find('.note-imageAttributes-btn');
                    $linkHref.val();
                    $linkClass.val();
                    $linkStyle.val();
                    $linkRole.val();
                    $linkTarget.val();
                    $linkRel.val();
                    if (imgInfo.imgLink) {
                        $linkHref.val(imgInfo.imgLink.attr('href'));
                        $linkClass.val(imgInfo.imgLink.attr('class'));
                        $linkStyle.val(imgInfo.imgLink.attr('style'));
                        $linkRole.val(imgInfo.imgLink.attr('role'));
                        $linkTarget.val(imgInfo.imgLink.attr('target'));
                        $linkRel.val(imgInfo.imgLink.attr('rel'));
                    }
                    ui.onDialogShown(self.$dialog, function() {
                        context.triggerEvent('dialog.shown');
                        $imageInput.replaceWith(
                            $imageInput.clone().on('change', function() {
                                var callbacks = options.callbacks;
                                if (callbacks.onImageUpload) {
                                    context.triggerEvent('image.upload', this.files[0]);
                                } else {
                                    readFileAsDataURL(this.files[0]).then(function(dataURL) {
                                        $imageSrc.val(dataURL);
                                    }).fail(function() {
                                        context.triggerEvent('image.upload.error');
                                    });
                                }
                            }).val('')
                        );
                        $editBtn.click(function(e) {
                            e.preventDefault();
                            deferred.resolve({
                                imgDom: imgInfo.imgDom,
                                title: $imageTitle.val(),
                                src: $imageSrc.val(),
                                alt: $imageAlt.val(),
                                width: $imageWidth.val(),
                                height: $imageHeight.val(),
                                class: $imageClass.val(),
                                style: $imageStyle.val(),
                                role: $imageRole.val(),
                                linkHref: $linkHref.val(),
                                linkTarget: $linkTarget.val(),
                                linkClass: $linkClass.val(),
                                linkStyle: $linkStyle.val(),
                                linkRel: $linkRel.val(),
                                linkRole: $linkRole.val()
                            }).then(function(img) {
                                context.triggerEvent('change', $editable.html());
                            });
                        });
                        $imageTitle.val(imgInfo.title);
                        $imageSrc.val(imgInfo.src);
                        $imageAlt.val(imgInfo.alt);
                        $imageWidth.val(imgInfo.width);
                        $imageHeight.val(imgInfo.height);
                        $imageClass.val(imgInfo.class);
                        $imageStyle.val(imgInfo.style);
                        $imageRole.val(imgInfo.role);
                        self.bindEnterKey($editBtn);
                        self.bindLabels();
                    });
                    ui.onDialogHidden(self.$dialog, function() {
                        $editBtn.off('click');
                        if (deferred.state() === 'pending') deferred.reject();
                    });
                    ui.showDialog(self.$dialog);
                });
            };
        }
    });
}));