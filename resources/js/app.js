import 'leaflet/dist/leaflet.css';
import L from 'leaflet';

// Fix for default markers in Leaflet with Webpack
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon-2x.png',
    iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
});

// WebGIS Map Class
class WebGISMap {
    constructor(containerId, options = {}) {
        this.containerId = containerId;
        this.map = null;
        this.currentLayers = {};
        this.currentYear = options.year || new Date().getFullYear();
        this.legend = null;

        // Default map options
        this.options = {
            center: [-5.1477, 119.4327], // Gowa coordinates
            zoom: 10,
            minZoom: 8,
            maxZoom: 18,
            ...options
        };

        // Land cover colors
        this.landCoverColors = {
            'Lahan Terbangun': '#ff0000',
            'Lahan Tidak Terbangun': '#8B4513',
            'Vegetasi': '#00ff00',
            'Perairan': '#0000ff'
        };

        this.init();
    }

    init() {
        // Initialize map
        this.map = L.map(this.containerId, {
            center: this.options.center,
            zoom: this.options.zoom,
            minZoom: this.options.minZoom,
            maxZoom: this.options.maxZoom
        });

        // Add base layer (OpenStreetMap)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(this.map);

        // Add scale control
        L.control.scale().addTo(this.map);

        // Initialize legend
        this.initLegend();

        // Load initial data
        this.loadYearData(this.currentYear);
    }

    initLegend() {
        this.legend = L.control({ position: 'bottomright' });

        this.legend.onAdd = (map) => {
            const div = L.DomUtil.create('div', 'legend');
            div.style.backgroundColor = 'white';
            div.style.padding = '10px';
            div.style.border = '2px solid rgba(0,0,0,0.2)';
            div.style.borderRadius = '5px';
            div.style.fontSize = '12px';
            div.style.lineHeight = '18px';
            div.style.color = 'black';

            div.innerHTML = '<h4 style="margin: 0 0 5px 0;">Klasifikasi Tutupan Lahan</h4>';

            Object.entries(this.landCoverColors).forEach(([label, color]) => {
                div.innerHTML += `
                    <div style="margin: 2px 0;">
                        <span style="display: inline-block; width: 18px; height: 18px; background-color: ${color}; margin-right: 5px; border: 1px solid #000;"></span>
                        ${label}
                    </div>
                `;
            });

            return div;
        };

        this.legend.addTo(this.map);
    }

    async loadYearData(year) {
        try {
            // Clear existing layers
            this.clearLayers();

            // Fetch data for the year
            const response = await fetch(`/api/map/year/${year}`);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const geojsonData = await response.json();

            if (geojsonData.features && geojsonData.features.length > 0) {
                // Add GeoJSON layer
                const layer = L.geoJSON(geojsonData, {
                    style: (feature) => this.getFeatureStyle(feature),
                    onEachFeature: (feature, layer) => this.onEachFeature(feature, layer)
                });

                this.currentLayers[year] = layer;
                layer.addTo(this.map);

                // Fit map to layer bounds
                this.map.fitBounds(layer.getBounds());
            } else {
                console.warn(`No data found for year ${year}`);
                this.showNoDataMessage(year);
            }

            this.currentYear = year;

        } catch (error) {
            console.error('Error loading year data:', error);
            this.showErrorMessage(`Error loading data for year ${year}`);
        }
    }

    getFeatureStyle(feature) {
        const properties = feature.properties || {};
        const landCoverType = this.detectLandCoverType(properties);

        return {
            fillColor: this.landCoverColors[landCoverType] || '#gray',
            weight: 2,
            opacity: 1,
            color: 'white',
            dashArray: '3',
            fillOpacity: 0.7
        };
    }

    detectLandCoverType(properties) {
        // Simple logic to detect land cover type from properties
        // This can be enhanced based on actual data structure
        const className = properties.class || properties.landcover || properties.type || '';

        if (className.toLowerCase().includes('built') || className.toLowerCase().includes('terbangun')) {
            return 'Lahan Terbangun';
        } else if (className.toLowerCase().includes('vegetation') || className.toLowerCase().includes('vegetasi')) {
            return 'Vegetasi';
        } else if (className.toLowerCase().includes('water') || className.toLowerCase().includes('perairan')) {
            return 'Perairan';
        } else {
            return 'Lahan Tidak Terbangun';
        }
    }

    onEachFeature(feature, layer) {
        const properties = feature.properties || {};

        // Create popup content
        let popupContent = '<div class="popup-content">';
        popupContent += `<h3>${properties.layer_name || 'Layer Information'}</h3>`;
        popupContent += `<p><strong>Tahun:</strong> ${properties.tahun || 'N/A'}</p>`;
        popupContent += `<p><strong>Tipe:</strong> ${this.detectLandCoverType(properties)}</p>`;

        if (properties.deskripsi) {
            popupContent += `<p><strong>Deskripsi:</strong> ${properties.deskripsi}</p>`;
        }

        // Add other properties
        Object.entries(properties).forEach(([key, value]) => {
            if (!['layer_id', 'layer_name', 'tahun', 'deskripsi'].includes(key) && value) {
                popupContent += `<p><strong>${key}:</strong> ${value}</p>`;
            }
        });

        popupContent += '</div>';

        layer.bindPopup(popupContent);

        // Add hover effects
        layer.on({
            mouseover: (e) => {
                const layer = e.target;
                layer.setStyle({
                    weight: 5,
                    color: '#666',
                    dashArray: '',
                    fillOpacity: 0.9
                });
                layer.bringToFront();
            },
            mouseout: (e) => {
                const layer = e.target;
                layer.setStyle(this.getFeatureStyle(feature));
            }
        });
    }

    clearLayers() {
        Object.values(this.currentLayers).forEach(layer => {
            this.map.removeLayer(layer);
        });
        this.currentLayers = {};
    }

    changeYear(year) {
        this.loadYearData(year);
    }

    showNoDataMessage(year) {
        const popup = L.popup()
            .setLatLng(this.map.getCenter())
            .setContent(`<div class="no-data-message">
                <h3>No Data Available</h3>
                <p>No land cover data found for year ${year}</p>
            </div>`)
            .openOn(this.map);
    }

    showErrorMessage(message) {
        const popup = L.popup()
            .setLatLng(this.map.getCenter())
            .setContent(`<div class="error-message">
                <h3>Error</h3>
                <p>${message}</p>
            </div>`)
            .openOn(this.map);
    }

    // Public methods
    getCurrentYear() {
        return this.currentYear;
    }

    getMap() {
        return this.map;
    }

    destroy() {
        if (this.map) {
            this.map.remove();
        }
    }
}

// Year Selector Component
class YearSelector {
    constructor(containerId, webgisMap, options = {}) {
        this.containerId = containerId;
        this.webgisMap = webgisMap;
        this.availableYears = options.years || [];
        this.currentYear = options.currentYear || new Date().getFullYear();

        this.init();
    }

    async init() {
        // Fetch available years if not provided
        if (this.availableYears.length === 0) {
            await this.fetchAvailableYears();
        }

        this.render();
        this.bindEvents();
    }

    async fetchAvailableYears() {
        try {
            const response = await fetch('/api/map/years');
            if (response.ok) {
                const data = await response.json();
                this.availableYears = data.map(item => item.tahun || item);
            }
        } catch (error) {
            console.error('Error fetching available years:', error);
        }
    }

    render() {
        const container = document.getElementById(this.containerId);
        if (!container) return;

        let html = `
            <div class="year-selector bg-white p-4 rounded-lg shadow-lg">
                <h3 class="text-lg font-semibold mb-3">Pilih Tahun</h3>
                <div class="flex flex-col space-y-2">
        `;

        // Create dropdown
        html += `
            <select id="year-dropdown" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        `;

        this.availableYears.forEach(year => {
            const selected = year == this.currentYear ? 'selected' : '';
            html += `<option value="${year}" ${selected}>${year}</option>`;
        });

        html += `
            </select>
            <button id="load-year-btn" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">
                Load Data
            </button>
        `;

        // Create slider if multiple years available
        if (this.availableYears.length > 1) {
            const minYear = Math.min(...this.availableYears);
            const maxYear = Math.max(...this.availableYears);

            html += `
                <div class="mt-4">
                    <label class="block text-sm font-medium mb-2">Year Slider:</label>
                    <input type="range" id="year-slider"
                           min="${minYear}" max="${maxYear}"
                           value="${this.currentYear}"
                           step="1"
                           class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                    <div class="flex justify-between text-xs text-gray-500 mt-1">
                        <span>${minYear}</span>
                        <span>${maxYear}</span>
                    </div>
                </div>
            `;
        }

        html += `
                </div>
            </div>
        `;

        container.innerHTML = html;
    }

    bindEvents() {
        const dropdown = document.getElementById('year-dropdown');
        const loadBtn = document.getElementById('load-year-btn');
        const slider = document.getElementById('year-slider');

        if (loadBtn) {
            loadBtn.addEventListener('click', () => {
                const selectedYear = dropdown ? dropdown.value : this.currentYear;
                this.changeYear(selectedYear);
            });
        }

        if (dropdown) {
            dropdown.addEventListener('change', (e) => {
                this.currentYear = e.target.value;
                if (slider) {
                    slider.value = e.target.value;
                }
            });
        }

        if (slider) {
            slider.addEventListener('input', (e) => {
                this.currentYear = e.target.value;
                if (dropdown) {
                    dropdown.value = e.target.value;
                }
                // Auto-load data when slider changes
                this.changeYear(e.target.value);
            });
        }
    }

    changeYear(year) {
        this.currentYear = year;
        this.webgisMap.changeYear(year);

        // Update URL parameter
        const url = new URL(window.location);
        url.searchParams.set('year', year);
        window.history.pushState({}, '', url);
    }
}

// Export classes for global use
window.WebGISMap = WebGISMap;
window.YearSelector = YearSelector;

// Auto-initialize map if container exists
document.addEventListener('DOMContentLoaded', function() {
    const mapContainer = document.getElementById('webgis-map');
    if (mapContainer) {
        // Get initial year from URL or use current year
        const urlParams = new URLSearchParams(window.location.search);
        const initialYear = urlParams.get('year') || new Date().getFullYear();

        // Initialize map
        const webgisMap = new WebGISMap('webgis-map', {
            year: initialYear
        });

        // Initialize year selector if container exists
        const yearSelectorContainer = document.getElementById('year-selector');
        if (yearSelectorContainer) {
            new YearSelector('year-selector', webgisMap, {
                currentYear: initialYear
            });
        }

        // Store map instance globally for debugging
        window.webgisMapInstance = webgisMap;
    }
});

// Theme Management System
class ThemeManager {
    constructor() {
        this.init();
    }

    init() {
        // Get current theme from localStorage or default to system preference
        const savedTheme = localStorage.getItem('theme');
        const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        const currentTheme = savedTheme || systemTheme;

        // Apply initial theme
        this.applyTheme(currentTheme);

        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                this.applyTheme(e.matches ? 'dark' : 'light');
            }
        });
    }

    applyTheme(theme) {
        const htmlElement = document.documentElement;

        if (theme === 'dark') {
            htmlElement.classList.add('dark');
        } else {
            htmlElement.classList.remove('dark');
        }

        // Update theme toggle icons if they exist
        this.updateToggleIcons(theme);

        // Dispatch custom event for other components
        window.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme } }));
    }

    updateToggleIcons(theme) {
        const lightIcon = document.getElementById('theme-toggle-light-icon');
        const darkIcon = document.getElementById('theme-toggle-dark-icon');

        if (lightIcon && darkIcon) {
            if (theme === 'dark') {
                lightIcon.classList.remove('hidden');
                darkIcon.classList.add('hidden');
            } else {
                lightIcon.classList.add('hidden');
                darkIcon.classList.remove('hidden');
            }
        }
    }

    toggleTheme() {
        const htmlElement = document.documentElement;
        const isDark = htmlElement.classList.contains('dark');
        const newTheme = isDark ? 'light' : 'dark';

        this.applyTheme(newTheme);
        localStorage.setItem('theme', newTheme);

        return newTheme;
    }

    getCurrentTheme() {
        return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
    }
}

// Initialize theme manager
const themeManager = new ThemeManager();

// Make theme manager globally available
window.themeManager = themeManager;

// Auto-bind theme toggle buttons
document.addEventListener('DOMContentLoaded', function() {
    const themeToggleBtn = document.getElementById('theme-toggle-btn');
    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', function() {
            themeManager.toggleTheme();
        });
    }
});
