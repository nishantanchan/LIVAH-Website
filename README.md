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

## Team workflow

Two people work on this site, each on their own branch:

| Person | Branch |
|---|---|
| Nishan | `nishan` |
| Samuel | `samuel` |

`main` is the shared, final version. Nobody commits to `main` directly. Changes reach it through pull requests from the personal branches.

### 1. Start work: switch to your branch and get the latest from `main`

```bash
git checkout samuel          # or: git checkout nishan
git pull origin main         # bring in anything the other person merged
```

### 2. Make and push your changes

```bash
# edit files
git add .
git commit -m "Describe your change"
git push origin samuel       # or: git push origin nishan
```

### 3. Merge into `main`

On GitHub, open a pull request from your branch into `main`. Have the other person review it, then merge.

### Avoiding conflicts

- Pull from `main` before starting work each time (step 1).
- Tell each other which pages you are editing, especially `style.css`, which every page shares.
- If GitHub reports a merge conflict, run `git pull origin main` on your branch, fix the marked sections in the affected files, then commit and push again.

### First-time setup

- Both people need collaborator access to the repository (owner: Settings → Collaborators).
- Authenticate with `gh auth login` or a GitHub Personal Access Token.
- If your branch does not exist yet, create it from `main`:

  ```bash
  git checkout main && git pull
  git checkout -b nishan
  git push -u origin nishan
  ```
