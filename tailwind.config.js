/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './**/*.php',
    './views/**/*.php',
    './app/**/*.php',
    './assets/js/**/*.js',
  ],
  theme: {
    container: {
      center: true,
      padding: { DEFAULT: '1rem', sm: '1.5rem', lg: '2rem', xl: '2.5rem' },
      screens: { '2xl': '1240px' },
    },
    extend: {
      fontFamily: {
        sans:    ['"Plus Jakarta Sans"', '"Helvetica Neue"', 'Helvetica', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        display: ['"Cormorant Garamond"', '"Cormorant"', 'Georgia', 'serif'],
        serif:   ['"Cormorant Garamond"', '"Cormorant"', 'Georgia', 'serif'],
        heading: ['"Plus Jakarta Sans"', '"Helvetica Neue"', 'Helvetica', 'sans-serif'],
        mono:    ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
      },
      letterSpacing: {
        'tightest': '-0.04em',
        'tighter':  '-0.02em',
        'display':  '-0.02em',
      },
      colors: {
        midnight: {
          DEFAULT: '#010d23',
          surface: '#071433',
          card:    '#0b1a3d',
          glass:   '#081630',
        },
        cobalt: {
          DEFAULT: '#0056fb',
          bright:  '#1163ff',
          glow:    '#1e6cff',
          soft:    '#eaf1ff',
        },
        lightbg: {
          DEFAULT: '#ffffff',
          muted:   '#f2f3f5',
        },
        muted: {
          DEFAULT: '#d3d5dd',
          2:       '#9aa0b4',
        },
        /* Back-compat aliases for inner & /admin views */
        paper: {
          DEFAULT: '#ffffff',
          pure:    '#ffffff',
          tint:    '#f2f3f5',
        },
        navy: {
          DEFAULT: '#010d23',
          deep:    '#010817',
          mid:     '#071433',
          soft:    '#3b465e',
          muted:   '#687287',
        },
        void: {
          DEFAULT: '#f2f3f5',
          50:  '#ffffff',
          100: '#f2f3f5',
          200: '#e6e8ec',
          300: '#dbdde0',
          400: '#8b8e94',
          500: '#5a6072',
        },
        chalk: {
          DEFAULT: '#010d23',
          dim:     'rgba(1, 13, 35, 0.75)',
          muted:   'rgba(1, 13, 35, 0.58)',
          quiet:   'rgba(1, 13, 35, 0.42)',
        },
        ink: {
          DEFAULT: '#010d23',
          50:  '#f8f9fb',
          100: '#f2f3f5',
          200: '#dbdde0',
          300: '#b9bcc2',
          400: '#8b8e94',
          500: '#5a6072',
        },
        primary: {
          DEFAULT: '#0056fb',
          hover:   '#1163ff',
          light:   '#3b82f6',
          dark:    '#0042c4',
        },
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
  ],
};
