(function() {
    "use strict";
    (function(element, components) {
        const el = element.createElement;
        const {useState: useState, createRoot: createRoot, Fragment: Fragment} = element;
        const {ColorPicker: ColorPicker, Panel: Panel, PanelBody: PanelBody, PanelRow: PanelRow} = components;
        function QrcdrColorPicker({initialColor: initialColor, inputName: inputName}) {
            const [color, setColor] = useState(initialColor);
            const wrapperStyle = {
                backgroundColor: color,
                padding: "15px",
                border: "1px solid #c3c4c7",
                borderRadius: "4px",
                display: "inline-block"
            };
            return el("div", {
                style: wrapperStyle
            }, el(ColorPicker, {
                color: color,
                onChangeComplete: newColor => setColor(newColor.hex),
                disableAlpha: true
            }), el("input", {
                type: "hidden",
                name: inputName,
                value: color
            }));
        }
        function ColorSettingsPanel({initialQrColor: initialQrColor, initialBgColor: initialBgColor, nameQrColor: nameQrColor, nameBgColor: nameBgColor}) {
            const [qrColor, setQrColor] = useState(initialQrColor);
            const [bgColor, setBgColor] = useState(initialBgColor);
            const placeholderContainerStyle = {
                marginBottom: "20px",
                maxWidth: "240px"
            };
            const placeholderOuterStyle = {
                backgroundColor: bgColor,
                width: "200px",
                height: "200px",
                padding: "10px",
                boxSizing: "border-box",
                transition: "background-color 0.3s ease",
                display: "flex",
                alignItems: "center",
                justifyContent: "center"
            };
            const colorPickersContainerStyle = {
                display: "flex",
                gap: "30px"
            };
            return el(Fragment, {}, el("div", {
                style: placeholderContainerStyle
            }, el("div", {
                style: placeholderOuterStyle
            }, el("svg", {
                width: "100%",
                height: "100%",
                viewBox: "0 0 16 16",
                fill: qrColor,
                xmlns: "http://www.w3.org/2000/svg",
                "aria-hidden": "true",
                focusable: "false",
                style: {
                    transition: "fill 0.3s ease"
                }
            }, el("path", {
                d: "M2 2h2v2H2z"
            }), el("path", {
                d: "M6 0v6H0V0zM5 1H1v4h4zM4 12H2v2h2z"
            }), el("path", {
                d: "M6 10v6H0v-6zm-5 1v4h4v-4zm11-9h2v2h-2z"
            }), el("path", {
                d: "M10 0v6h6V0zm5 1v4h-4V1zM8 1V0h1v2H8v2H7V1zm0 5V4h1v2zM6 8V7h1V6h1v2h1V7h5v1h-4v1H7V8zm0 0v1H2V8H1v1H0V7h3v1zm10 1h-1V7h1zm-1 0h-1v2h2v-1h-1zm-4 0h2v1h-1v1h-1zm2 3v-1h-1v1h-1v1H9v1h3v-2zm0 0h3v1h-2v1h-1zm-4-1v1h1v-2H7v1z"
            }), el("path", {
                d: "M7 12h1v3h4v1H7zm9 2v2h-3v-1h2v-1z"
            })))), el("div", {
                style: colorPickersContainerStyle
            }, el("div", {}, el(ColorPicker, {
                color: qrColor,
                onChangeComplete: newColor => setQrColor(newColor.hex),
                disableAlpha: true
            }), el("input", {
                type: "hidden",
                name: nameQrColor,
                value: qrColor
            }), el("p", {
                className: "description"
            }, qrcdrAdminVars.i18n.fgColor)), el("div", {}, el(ColorPicker, {
                color: bgColor,
                onChangeComplete: newColor => setBgColor(newColor.hex),
                disableAlpha: true
            }), el("input", {
                type: "hidden",
                name: nameBgColor,
                value: bgColor
            }), el("p", {
                className: "description"
            }, qrcdrAdminVars.i18n.bgColor))));
        }
        function initializeColorSettingsPanel() {
            const rootElement = document.getElementById("qrcdr-color-settings-root");
            if (!rootElement) return;
            const {qrColor: qrColor, qrBgcolor: qrBgcolor, nameQrColor: nameQrColor, nameQrBgcolor: nameQrBgcolor} = rootElement.dataset;
            const root = createRoot(rootElement);
            root.render(el(ColorSettingsPanel, {
                initialQrColor: qrColor,
                initialBgColor: qrBgcolor,
                nameQrColor: nameQrColor,
                nameBgColor: nameQrBgcolor
            }));
        }
        function initializeRangeSliders() {
            const rangeSliderRoots = document.querySelectorAll(".qrcdr-range-slider-wrapper");
            if (!rangeSliderRoots.length) return;
            rangeSliderRoots.forEach(rootElement => {
                const rangeInput = rootElement.querySelector(".qrcdr-range-slider-input");
                const rangeDisplay = rootElement.querySelector(".qrcdr-range-slider-display");
                if (rangeInput && rangeDisplay) {
                    rangeInput.addEventListener("input", e => {
                        rangeDisplay.textContent = e.target.value;
                        rootElement.style.borderRadius = e.target.value + "px";
                    });
                }
            });
        }
        function initializeColorPickers() {
            const colorPickerRoots = document.querySelectorAll(".qrcdr-color-picker-component");
            if (!colorPickerRoots.length) return;
            colorPickerRoots.forEach(rootElement => {
                const {initialColor: initialColor, inputName: inputName} = rootElement.dataset;
                if (initialColor && inputName) {
                    const root = createRoot(rootElement);
                    root.render(el(QrcdrColorPicker, {
                        initialColor: initialColor,
                        inputName: inputName
                    }));
                }
            });
        }
        function initializeTabs() {
            const tabContainer = document.querySelector(".qrcdr-tab-nav");
            if (!tabContainer) return;
            const navTabs = tabContainer.querySelectorAll(".nav-tab");
            const tabContents = tabContainer.querySelectorAll(".tabs-content");
            const refererInput = document.querySelector('input[name="_wp_http_referer"]');
            navTabs.forEach(tab => {
                tab.addEventListener("click", e => {
                    e.preventDefault();
                    navTabs.forEach(t => t.classList.remove("nav-tab-active"));
                    tabContents.forEach(c => c.classList.remove("active"));
                    tab.classList.add("nav-tab-active");
                    const targetContent = document.getElementById(`qrcdr-tab-${tab.dataset.tabId}`);
                    if (targetContent) {
                        targetContent.classList.add("active");
                    }
                    if (refererInput) {
                        const currentUrl = new URL(window.location.protocol + "//" + window.location.host + refererInput.value);
                        currentUrl.searchParams.set("tab", tab.dataset.tabId);
                        refererInput.value = currentUrl.pathname + currentUrl.search;
                    }
                });
            });
        }
        function initializeMediaUploader() {
            let mediaUploader;
            const placeholderUploadBtn = document.querySelector(".qrcdr-placeholder-upload");
            if (placeholderUploadBtn) {
                placeholderUploadBtn.addEventListener("click", e => {
                    e.preventDefault();
                    mediaUploader = wp.media({
                        title: qrcdrAdminVars.i18n.choosePlaceholder,
                        button: {
                            text: qrcdrAdminVars.i18n.chooseImage
                        },
                        multiple: false
                    });
                    mediaUploader.on("select", () => {
                        const attachment = mediaUploader.state().get("selection").first().toJSON();
                        document.querySelector(".qrcdr-placeholder").value = attachment.url;
                        document.querySelector(".qrcdr-get-placeholder").innerHTML = `<img src="${attachment.url}">`;
                    });
                    mediaUploader.open();
                });
            }
            const placeholderResetBtn = document.querySelector(".qrcdr-placeholder-reset");
            if (placeholderResetBtn) {
                placeholderResetBtn.addEventListener("click", e => {
                    e.preventDefault();
                    const defaultUrl = e.currentTarget.dataset.default;
                    document.querySelector(".qrcdr-placeholder").value = defaultUrl;
                    document.querySelector(".qrcdr-get-placeholder").innerHTML = `<img src="${defaultUrl}">`;
                });
            }
            const watermarksUploadBtn = document.querySelector(".qrcdr-watermarks-upload");
            if (watermarksUploadBtn) {
                watermarksUploadBtn.addEventListener("click", e => {
                    e.preventDefault();
                    mediaUploader = wp.media({
                        title: qrcdrAdminVars.i18n.chooseWatermarks,
                        button: {
                            text: qrcdrAdminVars.i18n.chooseWatermarks
                        },
                        multiple: "add"
                    });
                    mediaUploader.on("select", () => {
                        const attachments = mediaUploader.state().get("selection").toJSON();
                        const ids = [];
                        const previewContainer = document.querySelector(".qrcdr-get-watermarks");
                        previewContainer.innerHTML = "";
                        attachments.forEach(item => {
                            ids.push(item.id);
                            const thumbUrl = item.sizes.thumbnail ? item.sizes.thumbnail.url : item.url;
                            previewContainer.innerHTML += `<div data-id="${item.id}" class="qrcdr-wrap-watermark"><img src="${thumbUrl}"><a href="#" class="qrcdr-remove-template"><svg width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16 8A8 8 0 110 8a8 8 0 0116 0zm-4.146-3.146a.5.5 0 00-.708-.708L8 7.293 4.854 4.146a.5.5 0 10-.708.708L7.293 8l-3.147 3.146a.5.5 0 00.708.708L8 8.707l3.146 3.147a.5.5 0 00.708-.708L8.707 8l3.147-3.146z" clip-rule="evenodd"/></svg></a></div>`;
                        });
                        document.querySelector(".qrcdr-watermarks").value = ids.join(",");
                    });
                    mediaUploader.open();
                });
            }
            const watermarksContainer = document.querySelector(".qrcdr-get-watermarks");
            if (watermarksContainer) {
                watermarksContainer.addEventListener("click", e => {
                    const removeBtn = e.target.closest(".qrcdr-remove-template");
                    if (!removeBtn) return;
                    e.preventDefault();
                    const wrapper = removeBtn.closest(".qrcdr-wrap-watermark");
                    const idToRemove = wrapper.dataset.id;
                    const hiddenInput = document.querySelector(".qrcdr-watermarks");
                    const currentIds = hiddenInput.value.split(",");
                    const newIds = currentIds.filter(id => id !== idToRemove);
                    hiddenInput.value = newIds.join(",");
                    wrapper.remove();
                });
            }
        }
        document.addEventListener("DOMContentLoaded", () => {
            initializeColorPickers();
            initializeTabs();
            initializeMediaUploader();
            initializeRangeSliders();
            initializeColorSettingsPanel();
        });
    })(window.wp.element, window.wp.components);
})();
