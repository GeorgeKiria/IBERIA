# Installing Claude Code - Troubleshooting npm Permissions

## The Problem

When trying to install Claude Code globally with:
```bash
npm install -g @anthropic-ai/claude-code
```

You may encounter an `EACCES` permission error:
```
npm error code EACCES
npm error syscall mkdir
npm error path /usr/local/lib/node_modules/@anthropic-ai
npm error errno -13
npm error Error: EACCES: permission denied
```

This happens because npm tries to install global packages in a system directory that requires elevated permissions.

## Solutions (Recommended Order)

### Solution 1: Use npx (Recommended - No Installation Required)

The easiest solution is to use `npx` which runs the package without installing it globally:

```bash
npx @anthropic-ai/claude-code
```

**Benefits:**
- No permission issues
- Always uses the latest version
- No need to update manually
- Works immediately

### Solution 2: Fix npm Permissions (Recommended for Permanent Fix)

Configure npm to use a directory in your home folder for global installations:

```bash
# Create a directory for global installations
mkdir -p ~/.npm-global

# Configure npm to use this directory
npm config set prefix '~/.npm-global'

# Add the new directory to your PATH
# For bash, add to ~/.bashrc or ~/.bash_profile:
echo 'export PATH=~/.npm-global/bin:$PATH' >> ~/.bashrc
source ~/.bashrc

# For zsh, add to ~/.zshrc:
echo 'export PATH=~/.npm-global/bin:$PATH' >> ~/.zshrc
source ~/.zshrc

# Now install Claude Code
npm install -g @anthropic-ai/claude-code
```

### Solution 3: Use a Node Version Manager (Best Long-term Solution)

Using a Node version manager like `nvm` automatically handles permissions correctly:

#### Install nvm:
```bash
# Download and install nvm
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.0/install.sh | bash

# Reload your shell configuration
source ~/.bashrc  # or source ~/.zshrc for zsh

# Install the latest LTS version of Node.js
nvm install --lts

# Set it as default
nvm use --lts
nvm alias default node
```

#### Then install Claude Code:
```bash
npm install -g @anthropic-ai/claude-code
```

### Solution 4: Use sudo (Not Recommended)

As a last resort, you can use `sudo`, but this is **not recommended** as it can cause permission issues later:

```bash
sudo npm install -g @anthropic-ai/claude-code
```

**Why this is not recommended:**
- Can cause permission problems with future npm operations
- Creates security risks
- May break other npm packages
- Better to fix the root cause with Solutions 1-3

## Verification

After installation (if you chose Solution 2, 3, or 4), verify it works:

```bash
claude-code --version
```

If you used npx (Solution 1), just run:
```bash
npx @anthropic-ai/claude-code --version
```

## Platform-Specific Notes

### macOS
- Solutions 1-3 work best
- If you installed Node via Homebrew, permissions should already be correct
- Avoid using `sudo` with npm

### Linux
- Solutions 1-3 work best
- Check if Node was installed via package manager (apt, yum, etc.) which may require different permission handling
- Consider using nvm for better control

### Windows
- Generally doesn't have this issue
- May need to run terminal as Administrator for global installations
- Consider using Windows Terminal or PowerShell

## Still Having Issues?

If you continue to experience problems:

1. Check Node.js and npm versions:
   ```bash
   node --version
   npm --version
   ```

2. Clear npm cache:
   ```bash
   npm cache clean --force
   ```

3. Check npm configuration:
   ```bash
   npm config list
   ```

4. For more help, visit the [npm documentation](https://docs.npmjs.com/resolving-eacces-permissions-errors-when-installing-packages-globally)
