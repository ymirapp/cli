# Changelog

## [3.0.0](https://github.com/ymirapp/cli/compare/v2.6.1...v3.0.0) (2026-12-11)


### ⚠ BREAKING CHANGES

* rewrite cli to support non-wordpress projects

### Features

* Add `--skip-ssl` option for `database:import` command ([07d4c80](https://github.com/ymirapp/cli/commit/07d4c8004357d2fa90c746ee427800a1dfb8b210))
* Add `artisan` command ([37c9ae2](https://github.com/ymirapp/cli/commit/37c9ae2a1b4f2e3964f4a24fdeeeab33b1a2d298))
* Add `cache:modify` command ([50dfd44](https://github.com/ymirapp/cli/commit/50dfd4423d884753868ed3a4711778ec1e7b10b9))
* Add `force-assets` option to `project:deploy` command ([ca3d806](https://github.com/ymirapp/cli/commit/ca3d8067531aed033415582e31dda8dc4a96f1a9))
* Add `laravel:vapor:migrate` command ([5767f53](https://github.com/ymirapp/cli/commit/5767f53437338c65ac008ff5956ac93e639c5aef))
* Add a new build step to clean up the build directory ([a38b552](https://github.com/ymirapp/cli/commit/a38b55263d77ba26ff41b3e53190186c0ef2b78a)), closes [#16](https://github.com/ymirapp/cli/issues/16)
* Add cache engine to `cache:list` command ([af4e42f](https://github.com/ymirapp/cli/commit/af4e42fbfa469f924a7305cb1a39c1ad2b488ee8))
* Add default output flags to `artisan` and `wp` commands ([d6cf27a](https://github.com/ymirapp/cli/commit/d6cf27a3619735d09218c68df2abe0d9843a9ab0))
* Add default php version to project types ([a4d8497](https://github.com/ymirapp/cli/commit/a4d84974c04dbf6987a6bbf71aa073d10319b972))
* Add environment maintenance mode commands ([4cf5c0e](https://github.com/ymirapp/cli/commit/4cf5c0e67627757eccd1c08088dd4df9dc406bac))
* Add iam role provider connection workflow ([85b75f8](https://github.com/ymirapp/cli/commit/85b75f849b480243ff3874f9bea3728ffb9cb2f2))
* Add initialization step for migrating vapor configuration ([b4f00b2](https://github.com/ymirapp/cli/commit/b4f00b291ce7231d08bc87a6873115a6db3a1b36))
* Add support for building the image with a different architecture than the build environment ([9e9cd35](https://github.com/ymirapp/cli/commit/9e9cd3509a45998bb5b24ec8fd5b4eb5112ce316))
* Add support for configuring projects using the cloudflare plugin ([5051c1d](https://github.com/ymirapp/cli/commit/5051c1d7caf3850d2a98c4e6867eab68b5012b05))
* Add support for creating valkey cache clusters ([f630414](https://github.com/ymirapp/cli/commit/f63041467b870a4af1a290bbd2ddbd33991f0f5f))
* Add support for laravel projects ([813a137](https://github.com/ymirapp/cli/commit/813a1371b41af2baae5bd5d9abe4d2b1bcc144bc))
* Add support for podman to build container images ([afee2ed](https://github.com/ymirapp/cli/commit/afee2ed7c99687da916dedd307467febf8c2694c)), closes [#53](https://github.com/ymirapp/cli/issues/53)
* Add support for radicle ([608eb70](https://github.com/ymirapp/cli/commit/608eb7036da8ea9f212b53414336bd48c41bc2be))
* Bump deployed wp-cli version to 2.10.0 ([064aef8](https://github.com/ymirapp/cli/commit/064aef87e3cc126a1118204bc4efb38614df3227))
* Bump deployed wp-cli version to 2.11.0 ([22f02eb](https://github.com/ymirapp/cli/commit/22f02eb79b995db66abee60cd5f7027677797114))
* Bump deployed wp-cli version to 2.12.0 ([5cf989a](https://github.com/ymirapp/cli/commit/5cf989aa73f0821dc259b4e4844f95acc51336c5))
* Default image deployment question to `true` if docker is installed ([44cafd2](https://github.com/ymirapp/cli/commit/44cafd201d5d218023f2f9ed8cdcd1bea7ce778a))
* Display lambda error counts in environment metrics ([8774775](https://github.com/ymirapp/cli/commit/87747754ef536f2b33ddf9d4bd6b8266c407db6b))
* Display per-queue lambda metrics in environment metrics ([861c891](https://github.com/ymirapp/cli/commit/861c891c4210ce68f6cac1e5e36f179a8be54127))
* Display warnings when validating project configuration ([d25377d](https://github.com/ymirapp/cli/commit/d25377d86fc302e71410a77691ae85e13a020ee2))
* Enable health checks for new environments ([f41435b](https://github.com/ymirapp/cli/commit/f41435b1b6247a40d503432aa628642f5553b888))
* Let `uploads:import` continue when a file path is corrupted ([d87a703](https://github.com/ymirapp/cli/commit/d87a7038baca94c84b702ba6609867db9603de65))
* Make container image deployment the default ([77b2ec3](https://github.com/ymirapp/cli/commit/77b2ec3f8a8f3c3aa4653038d7f1a7e01b0641a1))
* Prompt for serverless database creation ([c5c12c6](https://github.com/ymirapp/cli/commit/c5c12c67021c6b95cf7cdcc13841bf7c255fb1e3))
* Require PHP 8.1 or later ([60667f9](https://github.com/ymirapp/cli/commit/60667f9df7af634faed3faf85312481a489f892e))
* Rewrite cli to support non-wordpress projects ([33305ac](https://github.com/ymirapp/cli/commit/33305ac4d201add879e62f8e574f168c1aeba99e))
* Show cloud provider status and authentication method in listings ([418692b](https://github.com/ymirapp/cli/commit/418692bbd40d57b39ee59d0bc397f34019878192))
* Split provider creation from credential submission ([b800cfc](https://github.com/ymirapp/cli/commit/b800cfc5f291f3ef65424a870cd02a007d570a4e))
* Support both `deployment` and `deployment.type` configuration options ([653ee67](https://github.com/ymirapp/cli/commit/653ee6738627824a6b000abb439dde7c549ec719))
* Support non-interactive provider authentication ([9d8034c](https://github.com/ymirapp/cli/commit/9d8034cc6a7a249b140f3932d77dacc32975a1eb))
* Support postgresql database servers ([5e4bb9f](https://github.com/ymirapp/cli/commit/5e4bb9f111f440f64c7baf5527930cac5bfa1b53))
* Support provider authentication updates ([ded4899](https://github.com/ymirapp/cli/commit/ded48991fb8b51e6c0419c616733170142b78b3b))
* Switch to using php for database import/export ([dd6bb08](https://github.com/ymirapp/cli/commit/dd6bb089287d8b36f90ea936976719f1118dd779))
* Switch to using placeholders in `Dockerfile` and add runtime options to `docker:create` ([6093d0d](https://github.com/ymirapp/cli/commit/6093d0d44f7fd9a11a623c8bba6f1b1b04439c4a))
* Update location of deployment type in project configuration ([76c35cf](https://github.com/ymirapp/cli/commit/76c35cf54544b77be0694641b3f9937c1fc65f06))
* Update wordpress project types default php version to 8.2 ([eb136e2](https://github.com/ymirapp/cli/commit/eb136e239e80e2217c8096e7d7d46bfa328a9293))
* Warn when deploying end-of-life PHP versions ([4cbc546](https://github.com/ymirapp/cli/commit/4cbc546a9fce1f75c4d3b922a4a546358cf73e9c))


### Bug Fixes

* `askSlug` method should return an empty string if the user answers nothing ([04fae1e](https://github.com/ymirapp/cli/commit/04fae1e713473be772d080b316ee6bd365ffb656))
* `cache:modify` command also needs new formatted cache type descriptions ([2506976](https://github.com/ymirapp/cli/commit/2506976a578628682a56ce77044bb44dd4ceaee0))
* Abort command when active team conflicts with project team ([2f59cc8](https://github.com/ymirapp/cli/commit/2f59cc867dadfb036facb1be72e51e84ecf28e14))
* Abort the project team guard if there's no active team ([3f9dc18](https://github.com/ymirapp/cli/commit/3f9dc181ac9da41a8a27c2d9053cb852cc58aa86))
* Add `execute` to list of formatted names ([53289dc](https://github.com/ymirapp/cli/commit/53289dc74816a060b8a63e5fcb096b3a4bf23705))
* All directory path methods should return a relative path if there's no base path ([f4e28d8](https://github.com/ymirapp/cli/commit/f4e28d88adeee6384a684c607fc3e60756ab7cf6))
* Check if we have a string before passing it to `trim` ([601ee0e](https://github.com/ymirapp/cli/commit/601ee0eca90745cb7da7378b85196ad7bd4f610c))
* Clean up upload streams safely ([f06de86](https://github.com/ymirapp/cli/commit/f06de86358b9830f69b9bf5e4161a57844b42b0c))
* Copy committed files that gitignore rules match into the build ([0708c1c](https://github.com/ymirapp/cli/commit/0708c1cc586c57babffbe4454214992328e22f5f))
* Deployment collection filtering in `ProcessAssetsStep` ([9790be0](https://github.com/ymirapp/cli/commit/9790be05500fa38d558c63946bcc6cc79261170d))
* Disable buildx attestations via environment variable instead of `--provenance` option ([9a1e587](https://github.com/ymirapp/cli/commit/9a1e587cd1a04fa6071a25c6c7fa763241d6dee8))
* Disable provenance for docker image builds ([cfd8a10](https://github.com/ymirapp/cli/commit/cfd8a109499e14de938847f0b595f0fae2ae758d))
* Display docker warning if it's not installed ([331b288](https://github.com/ymirapp/cli/commit/331b28801d11ada5a2e7cc696e1aaddd5a6e3438))
* Display new database server credentials after provisioning during project initialization ([28ef423](https://github.com/ymirapp/cli/commit/28ef42338c4ee54b88979701192651d7715158b7))
* Display region in project selection choices ([f41f87a](https://github.com/ymirapp/cli/commit/f41f87a7859bbe6b64480fe8c663e1cb7e916d68))
* Don't put a timeout when running `docker build` command ([b5d4f4d](https://github.com/ymirapp/cli/commit/b5d4f4d2d4c1cecbe386866b244183a737f6fddb))
* Don't put a timeout when running `docker push` command ([95f4213](https://github.com/ymirapp/cli/commit/95f4213b785e4999722889b8f215342ef4115b4a))
* Filter regional resources by region when `region` requirement is fullfilled ([f3d8d8c](https://github.com/ymirapp/cli/commit/f3d8d8cc1abbd5545b2d99501d5d6e9d7d731da5))
* Fix false negative when detecting wordpress installation ([9786217](https://github.com/ymirapp/cli/commit/978621748f31adb234b16a35ceebd51dd6cf7735))
* Fix infinite loop with `isInteractive` method call ([8b65d02](https://github.com/ymirapp/cli/commit/8b65d0285d1de1d4563742be60616b363e1eeaeb))
* Fix vapor migration build command nesting ([60b2dff](https://github.com/ymirapp/cli/commit/60b2dffbf14cfffe55c36ed7f7a604b94ffe033a))
* Handle mixed vapor php and docker runtimes ([9f1930b](https://github.com/ymirapp/cli/commit/9f1930bda51c688bdf23988c00a0381da5c992ff))
* Hide pending deployment steps from progress output ([81100e8](https://github.com/ymirapp/cli/commit/81100e872b82608387855cf265aed00076964904))
* Leave unminified block editor scripts out of wordpress zip archives ([b4a63df](https://github.com/ymirapp/cli/commit/b4a63df0ec0272fae0e8cf43c251025112028a27))
* Link IAM role setup guide ([cb3e3f6](https://github.com/ymirapp/cli/commit/cb3e3f68ffaebe19e49438cba6df17cae7ceba2d))
* Need to manually make directory when using `touch` ([a2ffd3d](https://github.com/ymirapp/cli/commit/a2ffd3d4be1a09307c3c0dcefa3deb1ac9a2b63a))
* Need to prompt for the cache engine if none is given ([297dcd6](https://github.com/ymirapp/cli/commit/297dcd684dc4d1afd16fd6d09f8d76797667c04e))
* Need to set the access token in the api client once we log in ([36304c4](https://github.com/ymirapp/cli/commit/36304c4d689f7cb47a0991a26dbfd98989db336d))
* Only use relative path to uploads directory when no `path` is given ([25ca259](https://github.com/ymirapp/cli/commit/25ca2599e3bcc041c7d97a8e5e6ab1b45246cd22))
* Pass docker registry password through stdin ([83c1365](https://github.com/ymirapp/cli/commit/83c13656d038f75ada53010027436455720447b1))
* Prevent `ProjectTeamGuardSubscriber` from making api calls when unauthenticated ([525a6c9](https://github.com/ymirapp/cli/commit/525a6c99b5b2863f6d8aaee662531ea64f6cf5ea))
* Prevent resource name collisions in `ApiClient` collections ([50d6214](https://github.com/ymirapp/cli/commit/50d621420991d90401c64c62f6cbe39959534ebb))
* Remove `assets` caching for staging environments ([d46c279](https://github.com/ymirapp/cli/commit/d46c279aa5a9b001017b1b988b9ec15f6de23cae))
* Remove interactive environment prompt from `docker:create` and default to shared `Dockerfile` ([7225d4d](https://github.com/ymirapp/cli/commit/7225d4d26244e16eae4c0ea2cd76ccfb81875af5))
* Remove redundant database import resource checks ([1a11383](https://github.com/ymirapp/cli/commit/1a11383a988adececf53956bdf62a05ff5aa2850))
* Replace deprecated symfony `!tagged` service tags ([89756b9](https://github.com/ymirapp/cli/commit/89756b9bcc49ea69291315632d55008b1bc578b2))
* Report the installed cli version ([5162abc](https://github.com/ymirapp/cli/commit/5162abcc9de8235913ebf66c64a34062850cfb42))
* Require connected providers for operational commands ([3213a27](https://github.com/ymirapp/cli/commit/3213a279a519474aac62a0166632ef668a710378))
* Retain php 7 flysystem dependency resolution ([d37e8b4](https://github.com/ymirapp/cli/commit/d37e8b4f0088e5fcd12db4d3488540606bfa9a62))
* Skip integration prompt when already configured ([3e50690](https://github.com/ymirapp/cli/commit/3e506907317c78bcc1fd231b6637685f0f90a94a))
* Standardize non-interactive input handling ([b2a26a3](https://github.com/ymirapp/cli/commit/b2a26a37d166134eb1763ec0dbd36e268913d78a))
* Stop the version check from failing commands when github is unavailable ([b7b3700](https://github.com/ymirapp/cli/commit/b7b370093f6a0c2e17e01db903a677f47e55258e))
* Stop treating cancelled deployments as successful ([8360d12](https://github.com/ymirapp/cli/commit/8360d1227a141cfd1136ade11b4cbf949ec4d6db))
* Use `which` instead of `command -v` for windows compatibility ([f01e5a8](https://github.com/ymirapp/cli/commit/f01e5a8ed9de0637490d911536ecefa79f6ccdcf))
* Use dynamic wait for establishing ssh tunnel to database server ([6159adc](https://github.com/ymirapp/cli/commit/6159adcb7e6486c5f385449f7ea392e9be5500e0))
* Use project region when performing cache and database project initialization steps ([16b13fd](https://github.com/ymirapp/cli/commit/16b13fd919dd29c144aaff61751ed1a04abc068c))
* Use touch to copy empty files to prevent `stream_copy_to_stream` failures ([4341ee7](https://github.com/ymirapp/cli/commit/4341ee7ec6c49f831b914f1666af62c150f627ad))
* Validate `--platform` option in `Dockerfile` ([b11eb82](https://github.com/ymirapp/cli/commit/b11eb826403270f1e5b6040200af6b173ad1590c))
* Wasn't passing the password properly to ftp adapter ([ac315ac](https://github.com/ymirapp/cli/commit/ac315acc2683ecfafdd18929c4c2f5f2cc66d7e6))
* Weight average lambda duration by invocations ([78298b1](https://github.com/ymirapp/cli/commit/78298b152a2536fc3842272e7337fb165509cbea))

## [2.6.1](https://github.com/ymirapp/cli/compare/v2.6.0...v2.6.1) (2026-12-11)


### Bug Fixes

* Report the installed cli version ([5162abc](https://github.com/ymirapp/cli/commit/5162abcc9de8235913ebf66c64a34062850cfb42))

## [2.6.0](https://github.com/ymirapp/cli/compare/v2.5.0...v2.6.0) (2026-12-11)


### Features

* Require PHP 8.1 or later ([60667f9](https://github.com/ymirapp/cli/commit/60667f9df7af634faed3faf85312481a489f892e))


### Bug Fixes

* Copy committed files that gitignore rules match into the build ([0708c1c](https://github.com/ymirapp/cli/commit/0708c1cc586c57babffbe4454214992328e22f5f))
* Leave unminified block editor scripts out of wordpress zip archives ([b4a63df](https://github.com/ymirapp/cli/commit/b4a63df0ec0272fae0e8cf43c251025112028a27))
* Link IAM role setup guide ([cb3e3f6](https://github.com/ymirapp/cli/commit/cb3e3f68ffaebe19e49438cba6df17cae7ceba2d))
* Stop the version check from failing commands when github is unavailable ([b7b3700](https://github.com/ymirapp/cli/commit/b7b370093f6a0c2e17e01db903a677f47e55258e))

## [2.5.0](https://github.com/ymirapp/cli/compare/v2.4.0...v2.5.0) (2026-10-28)


### Features

* Add environment maintenance mode commands ([4cf5c0e](https://github.com/ymirapp/cli/commit/4cf5c0e67627757eccd1c08088dd4df9dc406bac))
* Display lambda error counts in environment metrics ([8774775](https://github.com/ymirapp/cli/commit/87747754ef536f2b33ddf9d4bd6b8266c407db6b))
* Display per-queue lambda metrics in environment metrics ([861c891](https://github.com/ymirapp/cli/commit/861c891c4210ce68f6cac1e5e36f179a8be54127))
* Enable health checks for new environments ([f41435b](https://github.com/ymirapp/cli/commit/f41435b1b6247a40d503432aa628642f5553b888))
* Warn when deploying end-of-life PHP versions ([4cbc546](https://github.com/ymirapp/cli/commit/4cbc546a9fce1f75c4d3b922a4a546358cf73e9c))


### Bug Fixes

* Clean up upload streams safely ([f06de86](https://github.com/ymirapp/cli/commit/f06de86358b9830f69b9bf5e4161a57844b42b0c))
* Retain php 7 flysystem dependency resolution ([d37e8b4](https://github.com/ymirapp/cli/commit/d37e8b4f0088e5fcd12db4d3488540606bfa9a62))
* Stop treating cancelled deployments as successful ([8360d12](https://github.com/ymirapp/cli/commit/8360d1227a141cfd1136ade11b4cbf949ec4d6db))
* Weight average lambda duration by invocations ([78298b1](https://github.com/ymirapp/cli/commit/78298b152a2536fc3842272e7337fb165509cbea))

## [2.4.0](https://github.com/ymirapp/cli/compare/v2.3.3...v2.4.0) (2026-09-15)


### Features

* Add iam role provider connection workflow ([85b75f8](https://github.com/ymirapp/cli/commit/85b75f849b480243ff3874f9bea3728ffb9cb2f2))
* Show cloud provider status and authentication method in listings ([418692b](https://github.com/ymirapp/cli/commit/418692bbd40d57b39ee59d0bc397f34019878192))
* Split provider creation from credential submission ([b800cfc](https://github.com/ymirapp/cli/commit/b800cfc5f291f3ef65424a870cd02a007d570a4e))
* Support non-interactive provider authentication ([9d8034c](https://github.com/ymirapp/cli/commit/9d8034cc6a7a249b140f3932d77dacc32975a1eb))
* Support provider authentication updates ([ded4899](https://github.com/ymirapp/cli/commit/ded48991fb8b51e6c0419c616733170142b78b3b))


### Bug Fixes

* Pass docker registry password through stdin ([83c1365](https://github.com/ymirapp/cli/commit/83c13656d038f75ada53010027436455720447b1))
* Require connected providers for operational commands ([3213a27](https://github.com/ymirapp/cli/commit/3213a279a519474aac62a0166632ef668a710378))
* Skip integration prompt when already configured ([3e50690](https://github.com/ymirapp/cli/commit/3e506907317c78bcc1fd231b6637685f0f90a94a))
* Standardize non-interactive input handling ([b2a26a3](https://github.com/ymirapp/cli/commit/b2a26a37d166134eb1763ec0dbd36e268913d78a))

## [2.3.3](https://github.com/ymirapp/cli/compare/v2.3.2...v2.3.3) (2026-07-18)


### Bug Fixes

* Hide pending deployment steps from progress output ([81100e8](https://github.com/ymirapp/cli/commit/81100e872b82608387855cf265aed00076964904))
* Remove redundant database import resource checks ([1a11383](https://github.com/ymirapp/cli/commit/1a11383a988adececf53956bdf62a05ff5aa2850))

## [2.3.2](https://github.com/ymirapp/cli/compare/v2.3.1...v2.3.2) (2026-06-26)


### Bug Fixes

* Fix vapor migration build command nesting ([60b2dff](https://github.com/ymirapp/cli/commit/60b2dffbf14cfffe55c36ed7f7a604b94ffe033a))
* Handle mixed vapor php and docker runtimes ([9f1930b](https://github.com/ymirapp/cli/commit/9f1930bda51c688bdf23988c00a0381da5c992ff))

## [2.3.1](https://github.com/ymirapp/cli/compare/v2.3.0...v2.3.1) (2026-06-16)


### Bug Fixes

* Disable buildx attestations via environment variable instead of `--provenance` option ([9a1e587](https://github.com/ymirapp/cli/commit/9a1e587cd1a04fa6071a25c6c7fa763241d6dee8))

## [2.3.0](https://github.com/ymirapp/cli/compare/v2.2.1...v2.3.0) (2026-06-04)


### Features

* Prompt for serverless database creation ([c5c12c6](https://github.com/ymirapp/cli/commit/c5c12c67021c6b95cf7cdcc13841bf7c255fb1e3))

## [2.2.1](https://github.com/ymirapp/cli/compare/v2.2.0...v2.2.1) (2026-06-03)


### Bug Fixes

* Replace deprecated symfony `!tagged` service tags ([89756b9](https://github.com/ymirapp/cli/commit/89756b9bcc49ea69291315632d55008b1bc578b2))

## [2.2.0](https://github.com/ymirapp/cli/compare/v2.1.1...v2.2.0) (2026-06-02)


### Features

* Support postgresql database servers ([5e4bb9f](https://github.com/ymirapp/cli/commit/5e4bb9f111f440f64c7baf5527930cac5bfa1b53))

## [2.1.1](https://github.com/ymirapp/cli/compare/v2.1.0...v2.1.1) (2026-03-19)


### Bug Fixes

* Disable provenance for docker image builds ([cfd8a10](https://github.com/ymirapp/cli/commit/cfd8a109499e14de938847f0b595f0fae2ae758d))

## [2.1.0](https://github.com/ymirapp/cli/compare/v2.0.8...v2.1.0) (2026-03-15)


### Features

* Add `artisan` command ([37c9ae2](https://github.com/ymirapp/cli/commit/37c9ae2a1b4f2e3964f4a24fdeeeab33b1a2d298))
* Add `laravel:vapor:migrate` command ([5767f53](https://github.com/ymirapp/cli/commit/5767f53437338c65ac008ff5956ac93e639c5aef))
* Add a new build step to clean up the build directory ([a38b552](https://github.com/ymirapp/cli/commit/a38b55263d77ba26ff41b3e53190186c0ef2b78a)), closes [#16](https://github.com/ymirapp/cli/issues/16)
* Add default output flags to `artisan` and `wp` commands ([d6cf27a](https://github.com/ymirapp/cli/commit/d6cf27a3619735d09218c68df2abe0d9843a9ab0))
* Add default php version to project types ([a4d8497](https://github.com/ymirapp/cli/commit/a4d84974c04dbf6987a6bbf71aa073d10319b972))
* Add initialization step for migrating vapor configuration ([b4f00b2](https://github.com/ymirapp/cli/commit/b4f00b291ce7231d08bc87a6873115a6db3a1b36))
* Add support for laravel projects ([813a137](https://github.com/ymirapp/cli/commit/813a1371b41af2baae5bd5d9abe4d2b1bcc144bc))
* Switch to using placeholders in `Dockerfile` and add runtime options to `docker:create` ([6093d0d](https://github.com/ymirapp/cli/commit/6093d0d44f7fd9a11a623c8bba6f1b1b04439c4a))
* Update wordpress project types default php version to 8.2 ([eb136e2](https://github.com/ymirapp/cli/commit/eb136e239e80e2217c8096e7d7d46bfa328a9293))


### Bug Fixes

* Deployment collection filtering in `ProcessAssetsStep` ([9790be0](https://github.com/ymirapp/cli/commit/9790be05500fa38d558c63946bcc6cc79261170d))
* Display new database server credentials after provisioning during project initialization ([28ef423](https://github.com/ymirapp/cli/commit/28ef42338c4ee54b88979701192651d7715158b7))
* Remove interactive environment prompt from `docker:create` and default to shared `Dockerfile` ([7225d4d](https://github.com/ymirapp/cli/commit/7225d4d26244e16eae4c0ea2cd76ccfb81875af5))

## [2.0.8](https://github.com/ymirapp/cli/compare/v2.0.7...v2.0.8) (2026-02-12)


### Bug Fixes

* Prevent `ProjectTeamGuardSubscriber` from making api calls when unauthenticated ([525a6c9](https://github.com/ymirapp/cli/commit/525a6c99b5b2863f6d8aaee662531ea64f6cf5ea))

## [2.0.7](https://github.com/ymirapp/cli/compare/v2.0.6...v2.0.7) (2026-02-05)


### Bug Fixes

* Need to prompt for the cache engine if none is given ([297dcd6](https://github.com/ymirapp/cli/commit/297dcd684dc4d1afd16fd6d09f8d76797667c04e))

## [2.0.6](https://github.com/ymirapp/cli/compare/v2.0.5...v2.0.6) (2026-02-05)


### Bug Fixes

* Need to manually make directory when using `touch` ([a2ffd3d](https://github.com/ymirapp/cli/commit/a2ffd3d4be1a09307c3c0dcefa3deb1ac9a2b63a))

## [2.0.5](https://github.com/ymirapp/cli/compare/v2.0.4...v2.0.5) (2026-02-03)


### Bug Fixes

* Use touch to copy empty files to prevent `stream_copy_to_stream` failures ([4341ee7](https://github.com/ymirapp/cli/commit/4341ee7ec6c49f831b914f1666af62c150f627ad))

## [2.0.4](https://github.com/ymirapp/cli/compare/v2.0.3...v2.0.4) (2026-02-02)


### Bug Fixes

* Use project region when performing cache and database project initialization steps ([16b13fd](https://github.com/ymirapp/cli/commit/16b13fd919dd29c144aaff61751ed1a04abc068c))

## [2.0.3](https://github.com/ymirapp/cli/compare/v2.0.2...v2.0.3) (2026-02-02)


### Bug Fixes

* Filter regional resources by region when `region` requirement is fullfilled ([f3d8d8c](https://github.com/ymirapp/cli/commit/f3d8d8cc1abbd5545b2d99501d5d6e9d7d731da5))

## [2.0.2](https://github.com/ymirapp/cli/compare/v2.0.1...v2.0.2) (2026-01-22)


### Bug Fixes

* Remove `assets` caching for staging environments ([d46c279](https://github.com/ymirapp/cli/commit/d46c279aa5a9b001017b1b988b9ec15f6de23cae))

## [2.0.1](https://github.com/ymirapp/cli/compare/v2.0.0...v2.0.1) (2026-01-22)


### Bug Fixes

* Display region in project selection choices ([f41f87a](https://github.com/ymirapp/cli/commit/f41f87a7859bbe6b64480fe8c663e1cb7e916d68))
* Prevent resource name collisions in `ApiClient` collections ([50d6214](https://github.com/ymirapp/cli/commit/50d621420991d90401c64c62f6cbe39959534ebb))

## [2.0.0](https://github.com/ymirapp/cli/compare/v1.54.1...v2.0.0) (2026-01-20)


### ⚠ BREAKING CHANGES

* rewrite cli to support non-wordpress projects

### Features

* Rewrite cli to support non-wordpress projects ([33305ac](https://github.com/ymirapp/cli/commit/33305ac4d201add879e62f8e574f168c1aeba99e))


### Bug Fixes

* Validate `--platform` option in `Dockerfile` ([b11eb82](https://github.com/ymirapp/cli/commit/b11eb826403270f1e5b6040200af6b173ad1590c))

## [1.54.1](https://github.com/ymirapp/cli/compare/v1.54.0...v1.54.1) (2025-10-03)


### Bug Fixes

* Abort the project team guard if there's no active team ([3f9dc18](https://github.com/ymirapp/cli/commit/3f9dc181ac9da41a8a27c2d9053cb852cc58aa86))

## [1.54.0](https://github.com/ymirapp/cli/compare/v1.53.0...v1.54.0) (2025-10-03)


### Features

* Add support for building the image with a different architecture than the build environment ([9e9cd35](https://github.com/ymirapp/cli/commit/9e9cd3509a45998bb5b24ec8fd5b4eb5112ce316))
* Support both `deployment` and `deployment.type` configuration options ([653ee67](https://github.com/ymirapp/cli/commit/653ee6738627824a6b000abb439dde7c549ec719))


### Bug Fixes

* Abort command when active team conflicts with project team ([2f59cc8](https://github.com/ymirapp/cli/commit/2f59cc867dadfb036facb1be72e51e84ecf28e14))
* Add `execute` to list of formatted names ([53289dc](https://github.com/ymirapp/cli/commit/53289dc74816a060b8a63e5fcb096b3a4bf23705))

## [1.53.0](https://github.com/ymirapp/cli/compare/v1.52.0...v1.53.0) (2025-08-30)


### Features

* Update location of deployment type in project configuration ([76c35cf](https://github.com/ymirapp/cli/commit/76c35cf54544b77be0694641b3f9937c1fc65f06))

## [1.52.0](https://github.com/ymirapp/cli/compare/v1.51.1...v1.52.0) (2025-07-05)


### Features

* Bump deployed wp-cli version to 2.12.0 ([5cf989a](https://github.com/ymirapp/cli/commit/5cf989aa73f0821dc259b4e4844f95acc51336c5))


### Bug Fixes

* All directory path methods should return a relative path if there's no base path ([f4e28d8](https://github.com/ymirapp/cli/commit/f4e28d88adeee6384a684c607fc3e60756ab7cf6))
* Only use relative path to uploads directory when no `path` is given ([25ca259](https://github.com/ymirapp/cli/commit/25ca2599e3bcc041c7d97a8e5e6ab1b45246cd22))

## [1.51.1](https://github.com/ymirapp/cli/compare/v1.51.0...v1.51.1) (2025-04-03)


### Bug Fixes

* `askSlug` method should return an empty string if the user answers nothing ([04fae1e](https://github.com/ymirapp/cli/commit/04fae1e713473be772d080b316ee6bd365ffb656))
* `cache:modify` command also needs new formatted cache type descriptions ([2506976](https://github.com/ymirapp/cli/commit/2506976a578628682a56ce77044bb44dd4ceaee0))

## [1.51.0](https://github.com/ymirapp/cli/compare/v1.50.2...v1.51.0) (2025-03-30)


### Features

* Add cache engine to `cache:list` command ([af4e42f](https://github.com/ymirapp/cli/commit/af4e42fbfa469f924a7305cb1a39c1ad2b488ee8))
* Add support for creating valkey cache clusters ([f630414](https://github.com/ymirapp/cli/commit/f63041467b870a4af1a290bbd2ddbd33991f0f5f))
* Add support for radicle ([608eb70](https://github.com/ymirapp/cli/commit/608eb7036da8ea9f212b53414336bd48c41bc2be))


### Bug Fixes

* Fix false negative when detecting wordpress installation ([9786217](https://github.com/ymirapp/cli/commit/978621748f31adb234b16a35ceebd51dd6cf7735))

## [1.50.2](https://github.com/ymirapp/cli/compare/v1.50.1...v1.50.2) (2025-01-12)


### Bug Fixes

* Check if we have a string before passing it to `trim` ([601ee0e](https://github.com/ymirapp/cli/commit/601ee0eca90745cb7da7378b85196ad7bd4f610c))
* Display docker warning if it's not installed ([331b288](https://github.com/ymirapp/cli/commit/331b28801d11ada5a2e7cc696e1aaddd5a6e3438))
* Don't put a timeout when running `docker push` command ([95f4213](https://github.com/ymirapp/cli/commit/95f4213b785e4999722889b8f215342ef4115b4a))

## [1.50.1](https://github.com/ymirapp/cli/compare/v1.50.0...v1.50.1) (2024-12-27)


### Bug Fixes

* Don't put a timeout when running `docker build` command ([b5d4f4d](https://github.com/ymirapp/cli/commit/b5d4f4d2d4c1cecbe386866b244183a737f6fddb))

## [1.50.0](https://github.com/ymirapp/cli/compare/v1.49.0...v1.50.0) (2024-12-26)


### Features

* Add support for podman to build container images ([afee2ed](https://github.com/ymirapp/cli/commit/afee2ed7c99687da916dedd307467febf8c2694c)), closes [#53](https://github.com/ymirapp/cli/issues/53)
* Make container image deployment the default ([77b2ec3](https://github.com/ymirapp/cli/commit/77b2ec3f8a8f3c3aa4653038d7f1a7e01b0641a1))

## [1.49.0](https://github.com/ymirapp/cli/compare/v1.48.1...v1.49.0) (2024-12-20)


### Features

* Switch to using php for database import/export ([dd6bb08](https://github.com/ymirapp/cli/commit/dd6bb089287d8b36f90ea936976719f1118dd779))

## [1.48.1](https://github.com/ymirapp/cli/compare/v1.48.0...v1.48.1) (2024-11-20)


### Bug Fixes

* Use dynamic wait for establishing ssh tunnel to database server ([6159adc](https://github.com/ymirapp/cli/commit/6159adcb7e6486c5f385449f7ea392e9be5500e0))

## [1.48.0](https://github.com/ymirapp/cli/compare/v1.47.1...v1.48.0) (2024-09-28)


### Features

* bump deployed wp-cli version to 2.11.0 ([22f02eb](https://github.com/ymirapp/cli/commit/22f02eb79b995db66abee60cd5f7027677797114))

## [1.47.1](https://github.com/ymirapp/cli/compare/v1.47.0...v1.47.1) (2024-09-23)


### Bug Fixes

* need to set the access token in the api client once we log in ([36304c4](https://github.com/ymirapp/cli/commit/36304c4d689f7cb47a0991a26dbfd98989db336d))

## [1.47.0](https://github.com/ymirapp/cli/compare/v1.46.0...v1.47.0) (2024-08-30)


### Features

* add support for configuring projects using the cloudflare plugin ([5051c1d](https://github.com/ymirapp/cli/commit/5051c1d7caf3850d2a98c4e6867eab68b5012b05))
* default image deployment question to `true` if docker is installed ([44cafd2](https://github.com/ymirapp/cli/commit/44cafd201d5d218023f2f9ed8cdcd1bea7ce778a))


### Bug Fixes

* wasn't passing the password properly to ftp adapter ([ac315ac](https://github.com/ymirapp/cli/commit/ac315acc2683ecfafdd18929c4c2f5f2cc66d7e6))

## [1.46.0](https://github.com/ymirapp/cli/compare/v1.45.0...v1.46.0) (2024-06-28)


### Features

* add `--skip-ssl` option for `database:import` command ([07d4c80](https://github.com/ymirapp/cli/commit/07d4c8004357d2fa90c746ee427800a1dfb8b210))
* let `uploads:import` continue when a file path is corrupted ([d87a703](https://github.com/ymirapp/cli/commit/d87a7038baca94c84b702ba6609867db9603de65))

## [1.45.0](https://github.com/ymirapp/cli/compare/v1.44.0...v1.45.0) (2024-02-08)


### Features

* bump deployed wp-cli version to 2.10.0 ([064aef8](https://github.com/ymirapp/cli/commit/064aef87e3cc126a1118204bc4efb38614df3227))
* display warnings when validating project configuration ([d25377d](https://github.com/ymirapp/cli/commit/d25377d86fc302e71410a77691ae85e13a020ee2))

## [1.44.0](https://github.com/ymirapp/cli/compare/v1.43.2...v1.44.0) (2024-02-07)


### Features

* add `cache:modify` command ([50dfd44](https://github.com/ymirapp/cli/commit/50dfd4423d884753868ed3a4711778ec1e7b10b9))

## [1.43.2](https://github.com/ymirapp/cli/compare/v1.43.1...v1.43.2) (2024-01-20)


### Bug Fixes

* use `which` instead of `command -v` for windows compatibility ([f01e5a8](https://github.com/ymirapp/cli/commit/f01e5a8ed9de0637490d911536ecefa79f6ccdcf))

## [1.43.1](https://github.com/ymirapp/cli/compare/v1.43.0...v1.43.1) (2023-10-24)


### Bug Fixes

* fix infinite loop with `isInteractive` method call ([8b65d02](https://github.com/ymirapp/cli/commit/8b65d0285d1de1d4563742be60616b363e1eeaeb))

## [1.43.0](https://github.com/ymirapp/cli/compare/v1.42.0...v1.43.0) (2023-10-23)


### Features

* add `force-assets` option to `project:deploy` command ([ca3d806](https://github.com/ymirapp/cli/commit/ca3d8067531aed033415582e31dda8dc4a96f1a9))
* say how many asset files ymir was unable to process ([6787fc2](https://github.com/ymirapp/cli/commit/6787fc2738faca8a9cdcd7aa4aa4ebbfa21a1e7a))
