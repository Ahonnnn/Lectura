/** @type {import('tailwindcss').Config} */

export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'canvas': '#F5F5F7',
        'surface': '#FFFFFF',
        'on-surface': '#000000',
        'primary': '#000000',
        'on-primary': '#FFFFFF',
        'text-muted': '#667085',
        'cobalt-blue': '#3B62AD',
        'cobalt-tint': '#EDF0FF',
        'mustard-gold': '#C4922A',
        'mustard-tint': '#FFEED8',
        'emerald-sage': '#2B8A5E',
        'emerald-tint': '#C0FFD8',
        'soft-plum': '#8E44AD',
        'plum-tint': '#FEEBFF',
        'neutral-subtle': '#F0F0F2',
        'neutral-border': '#E2E2E4',
        'neutral-strong': '#1A1C1D',
        'error': '#BA1A1A',
        'on-error': '#FFFFFF',
      },
      borderRadius: {
        'sm': '6px',
        'DEFAULT': '10px',
        'md': '12px',
        'lg': '16px',
        'full': '9999px',
      },
      fontFamily: {
        'headline': ['"Inter"', 'sans-serif'],
        'title': ['"Inter"', 'sans-serif'],
        'body': ['"Inter"', 'sans-serif'],
        'label': ['"Inter"', 'sans-serif'],
      },
      fontSize: {
        'headline-lg': ['28px', { lineHeight: '34px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'headline-md': ['20px', { lineHeight: '26px', letterSpacing: '-0.3px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '22px', letterSpacing: '-0.15px', fontWeight: '600' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
      },
    },
  },
  plugins: [],
}