# @prc/social-builder

## 1.4.6

### Patch Changes

- 2af6d11: The Posts admin list adds a Social Packages column. It lists up to five linked social packages with their status, as the classic Posts list did. Turn it on from the list's view options.
- b54e35e: The Social Packages column on DataViews lists is now declared in PHP through the shell's Entity Fields bridge, with its link list rendered by a script module. The classic provider script and the `social.enabled` boot flag are gone.
- Updated dependencies [c4ed0fa]
    - @prc/components@1.3.5

## 1.4.2

### Patch Changes

- 1d96db5: These plugins now require the renamed PRC Shared plugin, `prc-shared`, instead of `prc-scripts`.
