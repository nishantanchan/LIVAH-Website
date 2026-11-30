# LIVAH Hospitality Solutions LLP — Website

Static marketing website for LIVAH Hospitality Solutions LLP, which provides FF&E, OS&E, sourcing, procurement and project solutions for the hospitality industry.

## Structure

| File | Purpose |
|---|---|
| `index.html` | Home page |
| `about.html` | About the company |
| `services.html` | Services overview |
| `ffe.html` | FF&E (Furniture, Fixtures & Equipment) details |
| `ose.html` | OS&E (Operating Supplies & Equipment) details |
| `contact.html` | Contact page |
| `style.css` | Shared styles for all pages |
| `script.js` | Mobile navigation menu toggle |

Plain HTML, CSS and JavaScript — no build step or dependencies.

## Local preview

Open `index.html` in a browser, or serve the folder locally:

```bash
python3 -m http.server 8000
# then visit http://localhost:8000
```

## Making changes

Day-to-day work happens on the `samuel` branch; `main` is updated by merging a pull request from it.

```bash
git checkout samuel or main
git pull                     # get the latest
# edit files
git add .
git commit -m "Describe your change"
git push origin samuel
```

Then open a pull request from `samuel` into `main` on GitHub to get the changes onto `main`.

You need collaborator access to this repository to push. Authenticate with `gh auth login` or a GitHub Personal Access Token.
