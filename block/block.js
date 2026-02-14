( function( blocks, element, blockEditor, components ) {
	'use strict';

	var el = element.createElement;
	const { registerBlockType } = blocks;
	const { InspectorControls, useBlockProps } = blockEditor;
	const { PanelBody, SelectControl, ColorPalette, ToggleControl, RangeControl, Placeholder } = components;

	const iconSvg ="M6.2,2.6H2.7v3.5h3.5V2.6z M5,5H3.9V3.8H5V5z M13.2,2.6H9.7v3.5h3.5V2.6z M12,5h-1.2V3.8H12V5z M6.2,9.7H2.7v3.5h3.5V9.7z M5,12H3.9v-1.2H5V12z M15.2,0H0v15.2L4.8,20H20V4.9L15.2,0z M7.3,14.3H1.5V8.5h5.8V14.3z M7.3,7.3H1.5V1.4h5.8V7.3z M14.3,12h-1.2 v1.2h1.2v1.2h-1.2v-1.2H12v1.2h-1.2v-1.2H9.7v1.2H8.5v-1.2h1.2V12H8.5V8.5h1.2v1.2h1.2v3.5H12V9.7h1.2V8.5h1.2V12z M14.3,7.3H8.5 V1.4h5.8V7.3z";
	const iconEl = el('svg', { width: 20, height: 20, fill: '#555d66' }, el('path', { d: iconSvg }));
	const dragHandleIcon = el('svg', { width: 16, height: 16, viewBox: '0 0 24 24', fill: 'currentColor', className: 'qrcdr-drag-handle-icon' },
		el('path', { d: 'M3 15h18v-2H3v2zm0 4h18v-2H3v2zm0-8h18V9H3v2zm0-6v2h18V6H3z' })
	);

	const selectSidebar = [ { label: 'Left', value: 'left' }, { label: 'Right', value: 'right' } ];

	const initialTabs = Object.keys(QRCDRblock.tabs).map(key => ({ id: key, label: QRCDRblock.tabs[key].label, className: QRCDRblock.tabs[key].className || '', enabled: false }));
	const initialFeatures = Object.keys(QRCDRblock.features).map(key => ({ id: key, label: QRCDRblock.features[key].label, className: QRCDRblock.features[key].className || '', enabled: false }));

	registerBlockType( 'qrcdr/qrcdr-block', {
		icon: iconEl,
		attributes: {
			qrcdr_sidebar: { type: 'string', default: 'right' },
			qrcdr_tabs: { type: 'array', default: initialTabs },
			qrcdr_features: { type: 'array', default: initialFeatures },
			qrcdr_color: { type: 'string', default: QRCDRblock.main_color },
			qrcdr_collapse: { type: 'boolean', default: false },
			qrcdr_single: { type: 'boolean', default: false },
			qrcdr_border_radius_value: { type: 'number', default: 0 },
			qrcdr_text_field: { type: 'string', default: '' },
		},

		edit: function( props ) {
		    const blockProps = useBlockProps();
		    const { attributes, setAttributes } = props;

			// Utilizziamo useEffect per eseguire questo controllo solo una volta quando il blocco viene caricato nell'editor.
			// Questo previene loop infiniti di aggiornamento.
			element.useEffect(() => {

				// 1. Prendi le liste aggiornate delle opzioni disponibili dall'oggetto localizzato.
				const availableTabs = QRCDRblock.tabs;
				const availableFeatures = QRCDRblock.features;

				// 2. Prendi le liste salvate negli attributi del blocco.
				const savedTabs = attributes.qrcdr_tabs;
				const savedFeatures = attributes.qrcdr_features;

				// 3. Sincronizza le liste.
				// Creiamo una mappa delle opzioni salvate per una ricerca più veloce.
				const savedTabsMap = new Map(savedTabs.map(t => [t.id, t]));
				const savedFeaturesMap = new Map(savedFeatures.map(f => [f.id, f]));

				// Creiamo la nuova lista di tab sincronizzata.
				const synchronizedTabs = Object.keys(availableTabs).map(key => {
					const availableTab = {
						id: key,
						label: availableTabs[key].label,
						className: availableTabs[key].className || ''
					};
					// Se il tab esisteva già, manteniamo il suo stato salvato (es. 'enabled').
					// Altrimenti, è un nuovo tab e lo aggiungiamo con lo stato di default ('enabled: false').
					return savedTabsMap.has(key)
						? { ...availableTab, enabled: savedTabsMap.get(key).enabled }
						: { ...availableTab, enabled: false };
				});

				// Facciamo lo stesso per le features.
				const synchronizedFeatures = Object.keys(availableFeatures).map(key => {
					const availableFeature = {
						id: key,
						label: availableFeatures[key].label,
						className: availableFeatures[key].className || ''
					};
					return savedFeaturesMap.has(key)
						? { ...availableFeature, enabled: savedFeaturesMap.get(key).enabled }
						: { ...availableFeature, enabled: false };
				});

				// 4. Aggiorna gli attributi solo se necessario.
				// Confrontiamo la lunghezza delle liste per vedere se sono state aggiunte nuove opzioni.
				if (savedTabs.length !== synchronizedTabs.length || JSON.stringify(savedTabs) !== JSON.stringify(synchronizedTabs)) {
					setAttributes({ qrcdr_tabs: synchronizedTabs });
				}
				if (savedFeatures.length !== synchronizedFeatures.length || JSON.stringify(savedFeatures) !== JSON.stringify(synchronizedFeatures)) {
					setAttributes({ qrcdr_features: synchronizedFeatures });
				}

			}, []); // L'array vuoto [] assicura che questo "effetto" venga eseguito solo al montaggio del componente.

		    const { qrcdr_sidebar, qrcdr_tabs, qrcdr_color, qrcdr_collapse, qrcdr_single, qrcdr_features, qrcdr_border_radius_value, qrcdr_text_field } = attributes;

		    let draggedItemIndex = null;
		    let dragContainer = null;

			let dragGhost = null; // Elemento fantasma per il touch
			let initialTouchY = 0; // Posizione Y iniziale del touch (non usata direttamente ma utile per debugging o logica più complessa)
			let currentTouchElement = null; // Elemento sotto il touch corrente
			let initialGhostOffsetX = 0; // Store initial touch offset for consistent drag
		    let initialGhostOffsetY = 0;

			const reorderArray = (list, startIndex, endIndex) => {
		        const result = Array.from(list);
		        const [removed] = result.splice(startIndex, 1);
		        const finalIndex = startIndex < endIndex ? endIndex - 1 : endIndex;
		        result.splice(finalIndex, 0, removed);
		        return result;
		    };

			const startDrag = (event, index, originalElement) => {
		        draggedItemIndex = index;

		        dragContainer = originalElement.closest('.qrcdr-sortable-container');
		        if (dragContainer) {
		            dragContainer.classList.add('is-dragging-active');
		        }

		        originalElement.classList.add('is-dragging');

		        // Crea e gestisci il nostro custom dragGhost SOLO per eventi touch
		        if (event.touches && event.touches.length > 0) {
		            const clone = originalElement.cloneNode(true);
		            clone.classList.add('qrcdr-drag-ghost');
		            document.body.appendChild(clone);
		            dragGhost = clone;

		            const rect = originalElement.getBoundingClientRect();
		            const touch = event.touches[0];

		            // Calcola l'offset iniziale dal punto di tocco all'angolo in alto a sinistra dell'elemento originale
		            initialGhostOffsetX = touch.clientX - rect.left;
		            initialGhostOffsetY = touch.clientY - rect.top;

		            // Imposta la posizione iniziale del fantasma
		            dragGhost.style.left = `${touch.clientX - initialGhostOffsetX}px`;
		            dragGhost.style.top = `${touch.clientY - initialGhostOffsetY}px`;
					dragGhost.style.width = `${rect.width}px`;

		        } else if (event.dataTransfer) { // Evento drag del mouse (il browser gestisce l'immagine di trascinamento)
                    // Nessun dragGhost personalizzato creato qui, il browser lo gestisce.
                    // handleDragStart si occupa già dell'immagine di trascinamento del browser.
                }
		    };

			const handleDragStart = (event, index) => { // Questa è per il drag-and-drop nativo del desktop (mouse)
				event.dataTransfer.effectAllowed = 'move';

                const originalElement = event.currentTarget.closest('.qrcdr-sortable-item');
                // Crea un clone temporaneo per l'immagine di trascinamento del browser (questo è separato dal nostro 'dragGhost')
                const tempClone = originalElement.cloneNode(true);
                tempClone.classList.add('qrcdr-drag-ghost'); // Applica stili rilevanti all'immagine di trascinamento del browser
                document.body.appendChild(tempClone); // Appende temporaneamente per setDragImage

                const rect = originalElement.getBoundingClientRect();
                const offsetX = event.clientX - rect.left;
                const offsetY = event.clientY - rect.top;
                event.dataTransfer.setDragImage(tempClone, offsetX, offsetY);

                setTimeout(() => {
                    document.body.removeChild(tempClone); // Rimuovi l'elemento temporaneo dopo che il browser ha acquisito l'immagine
                }, 0);

                // Chiama la funzione unificata startDrag per inizializzare lo stato interno, ma non creerà un `dragGhost` per il desktop.
                startDrag(event, index, originalElement);
			};

		    const onDropZoneDragEnter = (event) => { event.currentTarget.classList.add('is-active'); };
		    const onDropZoneDragLeave = (event) => { event.currentTarget.classList.remove('is-active'); };
		    const onDropZoneDragOver = (event) => { event.preventDefault(); };
		    const onDropZoneDrop = (event, dropIndex, listName) => {
		        event.preventDefault();
		        if (draggedItemIndex === null) return;

		        const currentList = attributes[listName];
		        const reorderedList = reorderArray(currentList, draggedItemIndex, dropIndex);

		        const update = {};
		        update[listName] = reorderedList;
		        setAttributes(update);
		    };

			const endDrag = () => {
		        if (dragContainer) {
		            dragContainer.classList.remove('is-dragging-active');
		        }
                // Rimuovi dragGhost solo se è stato creato (cioè per eventi touch) E se è ancora nel DOM
				if (dragGhost && document.body.contains(dragGhost)) {
					document.body.removeChild(dragGhost);
				}
				dragGhost = null; // Resetta sempre il riferimento a dragGhost
		        draggedItemIndex = null;
		        dragContainer = null;
				currentTouchElement = null;
		        document.querySelectorAll('.is-dragging').forEach(el => el.classList.remove('is-dragging'));
		        document.querySelectorAll('.qrcdr-drop-zone.is-active').forEach(el => el.classList.remove('is-active'));
		    };

		    const onDragEnd = () => {
				endDrag();
		    };

			// Touch Event Handlers
			const handleTouchStart = (event, index) => {
				if (event.touches.length !== 1) return; // Solo un touch alla volta
				event.preventDefault(); // Impedisce il default per iniziare il drag

				initialTouchY = event.touches[0].clientY; // Non usata direttamente, ma utile per contesto
				startDrag(event, index, event.currentTarget.closest('.qrcdr-sortable-item')); // Chiama la nuova startDrag
			};

			const handleTouchMove = (event) => {
				if (draggedItemIndex === null || !dragGhost) return;
				event.preventDefault(); // Impedisce lo scrolling mentre si trascina

				const touch = event.touches[0];

				// Usa l'offset iniziale memorizzato per un follow coerente
				dragGhost.style.left = `${touch.clientX - initialGhostOffsetX}px`;
				dragGhost.style.top = `${touch.clientY - initialGhostOffsetY}px`;
				// Simula drag over per le drop zone
				const targetElement = document.elementFromPoint(touch.clientX, touch.clientY);
				if (targetElement) {
					// Rimuovi 'is-active' da tutte le drop zone
					document.querySelectorAll('.qrcdr-drop-zone.is-active').forEach(el => el.classList.remove('is-active'));

					// Se il target è una drop zone, aggiungi 'is-active'
					const dropZone = targetElement.closest('.qrcdr-drop-zone');
					if (dropZone) {
						dropZone.classList.add('is-active');
						currentTouchElement = dropZone;
					} else {
						currentTouchElement = null;
					}
				}
			};

			const handleTouchEnd = (event, listName) => {
				if (draggedItemIndex === null) return;
				event.preventDefault(); // Impedisce l'evento click dopo il drag

				let dropIndex = draggedItemIndex; // Se non c'è una dropzone valida, rimane nella posizione originale

				if (currentTouchElement && currentTouchElement.classList.contains('qrcdr-drop-zone')) {
					// Trova l'indice della drop zone
					const dropZones = Array.from(dragContainer.querySelectorAll('.qrcdr-drop-zone'));
					dropIndex = dropZones.indexOf(currentTouchElement);
				}

				// Chiama la logica di drop
				if (dropIndex !== -1) {
					onDropZoneDrop(event, dropIndex, listName);
				}

				endDrag();
			};

		    const onChange_qrcdr_sidebar = (value) => { setAttributes({qrcdr_sidebar: value}); };
		    const onChange_qrcdr_border_radius_value = (value) => { setAttributes({qrcdr_border_radius_value: value}); };
		    const onToggleTab = (tabId, isEnabled) => { const newTabs = qrcdr_tabs.map(tab => (tab.id === tabId) ? { ...tab, enabled: isEnabled } : tab); setAttributes({ qrcdr_tabs: newTabs }); };
		    const onToggleFeature = (featureId, isEnabled) => { const newFeatures = qrcdr_features.map(feature => (feature.id === featureId) ? { ...feature, enabled: isEnabled } : feature); setAttributes({ qrcdr_features: newFeatures }); };
		    
		    const hexToRgb = (hex) => {if (!hex || typeof hex !== 'string') return { r: 0, g: 0, b: 0 };let r = 0, g = 0, b = 0;if (hex.length === 4) {r = parseInt(hex[1] + hex[1], 16);g = parseInt(hex[2] + hex[2], 16);b = parseInt(hex[3] + hex[3], 16);} else if (hex.length === 7) {r = parseInt(hex.substring(1, 3), 16);g = parseInt(hex.substring(3, 5), 16);b = parseInt(hex.substring(5, 7), 16);}return { r, g, b };};
		    const getContrastTextColor = (bgColor) => {const { r, g, b } = hexToRgb(bgColor);const brightness = (r * 299 + g * 587 + b * 114) / 1000;return brightness > 128 ? '#1E1E1E' : '#F6F6F6';};
		    const textColor = getContrastTextColor(qrcdr_color);
		    const reactiveStyles = { borderRadius: `${qrcdr_border_radius_value}px` };
		    const buttonStyles = { backgroundColor: qrcdr_color, color: textColor, ...reactiveStyles };

			const createSortableList = (items, listName) => {
		    	if (!Array.isArray(items)) {
					return null;
				}
		        const elements = items.reduce((acc, item, index) => {
		            acc.push(el('div', { key: `dropzone-${index}`, className: 'qrcdr-drop-zone', onDragOver: onDropZoneDragOver, onDragEnter: onDropZoneDragEnter, onDragLeave: onDropZoneDragLeave, onDrop: (e) => onDropZoneDrop(e, index, listName) }));

		            acc.push(el('div', {
		                key: item.id,
		                className: `qrcdr-sortable-item ${item.className}`,
		            },
						el('div', { className: 'qrcdr-sortable-item-content' },
							el(ToggleControl, {
								label: item.label,
								checked: item.enabled,
								onChange: (isEnabled) => listName === 'qrcdr_tabs' ? onToggleTab(item.id, isEnabled) : onToggleFeature(item.id, isEnabled)
							})
						),
		                el('div', { // Drag Handle
		                    className: 'qrcdr-drag-handle',
		                    draggable: true, // Questo sarà solo per il mouse
		                    onDragStart: (e) => handleDragStart(e, index),
		                    onDragEnd: onDragEnd,
							// Touch events per il drag handle
							onTouchStart: (e) => handleTouchStart(e, index),
							onTouchMove: handleTouchMove,
							onTouchEnd: (e) => handleTouchEnd(e, listName),
							onTouchCancel: endDrag,
		                }, dragHandleIcon)
		            ));
		            return acc;
		        }, []);

		        elements.push(el('div', { key: `dropzone-${items.length}`, className: 'qrcdr-drop-zone', onDragOver: onDropZoneDragOver, onDragEnter: onDropZoneDragEnter, onDragLeave: onDropZoneDragLeave, onDrop: (e) => onDropZoneDrop(e, items.length, listName) }));

		        return el('div', { className: 'qrcdr-sortable-container' }, elements);
		    };
			const tabsCheckboxes = createSortableList(qrcdr_tabs, 'qrcdr_tabs');
			const featuresCheckboxes = createSortableList(qrcdr_features, 'qrcdr_features');
			
			return [
				el( InspectorControls, { key: 'inspector' },
					el( PanelBody, {},
						el( SelectControl, { label: QRCDRblock.i18n.sidebar, value: qrcdr_sidebar, options: selectSidebar, onChange: onChange_qrcdr_sidebar } )
					),
					el( PanelBody, { title: 'Services', initialOpen: true },
						el( 'div', { key: 'tabs-group', className: 'qrcdr-form-group' }, tabsCheckboxes )
					),
					el( PanelBody, { title: 'Features', initialOpen: true },
						el( 'div', { key: 'features-group', className: 'qrcdr-form-group' }, featuresCheckboxes ),
						el( 'p', {}, QRCDRblock.i18n.features_accordion ),
						el( ToggleControl, { label: QRCDRblock.i18n.collapse_options, checked: qrcdr_collapse, onChange: (value) => setAttributes({ qrcdr_collapse: value }) } ),
						el( ToggleControl, { label: QRCDRblock.i18n.single_option_open, checked: qrcdr_single, onChange: (value) => setAttributes({ qrcdr_single: value }) } )
					)
				),
				el( 'div', { ...blockProps, key: 'editor' },
					el( Placeholder, { icon: iconEl, label: "QRcdr" },
						el( 'div', { key: 'placeholder-content' },
							el( 'div', { key: 'color-group', className: 'qrcdr-form-group' },
								el( 'div', {}, el( 'p', {}, QRCDRblock.i18n.primary_color ), el( ColorPalette, { value: qrcdr_color, onChange: (value) => setAttributes({qrcdr_color: value}), clearable: false } ) ),
								el( 'div', {}, el( 'p', { className: 'components-base-control__label' }, QRCDRblock.i18n.border_radius ), el( 'div', {}, el( RangeControl, { label: QRCDRblock.i18n.value, value: qrcdr_border_radius_value, onChange: onChange_qrcdr_border_radius_value, min: 0, max: 30, step: 1 } ) ) ), // Anche questa riga ora funziona
								el( 'div', {}, el( 'div', {}, el( 'div', { className: 'qrcdr-btn-placeholder', style: buttonStyles }, 'Button' ), el('textarea', { className: 'qrcdr-input-placeholder components-text-control__input', style: reactiveStyles, value: qrcdr_text_field, disabled: true, onChange: ( event ) => setAttributes( { qrcdr_text_field: event.target.value } ) }) ) ),
							)
						)
					)
				)
			];
		},

		save: function (props) {
			const { qrcdr_sidebar, qrcdr_color, qrcdr_collapse, qrcdr_single, qrcdr_tabs, qrcdr_features, qrcdr_border_radius_value } = props.attributes;
			const qrcdr_tabs_array = qrcdr_tabs.filter(tab => tab.enabled).map(tab => tab.id);
			const qrcdr_features_array = qrcdr_features.filter(feature => feature.enabled).map(feature => feature.id);
			const borderRadiusString = qrcdr_border_radius_value + 'px';
			return '[qrcdr sidebar="' + qrcdr_sidebar + '" tabs="' + qrcdr_tabs_array.join(',') + '" features="' + qrcdr_features_array.join(',') + '" color="' + qrcdr_color + '" collapse="' + qrcdr_collapse + '" single="' + qrcdr_single + '" border_radius="' + borderRadiusString + '"]';
		},
	});
})(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components
);