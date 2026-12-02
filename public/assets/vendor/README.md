# Third-party libraries

Copied here (not loaded from a CDN) so the site's Content-Security-Policy can stay `script-src 'self'`.

| File | Library | Version | Licence |
|---|---|---|---|
| `gsap.min.js`, `ScrollTrigger.min.js`, `SplitText.min.js` | [GSAP](https://gsap.com) | 3.15.1 | [GSAP Standard License](https://gsap.com/standard-license): free, including commercial use |
| `lenis.min.js` | [Lenis](https://github.com/darkroomengineering/lenis) smooth scroll | 1.3.30 | MIT |

To update: `npm i gsap lenis` in any temporary folder, then copy the files from `node_modules/gsap/dist/` and `node_modules/lenis/dist/`.
