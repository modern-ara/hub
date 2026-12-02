# Ara Decoome Bridge v2.0.0 — Build manifest

This branch is the isolated development line for the new independent WooCommerce integration.

- Package version: 2.0.0
- Local ZIP filename: `ara-decoome-bridge-v2.0.0.zip`
- Local ZIP SHA-256: `1a5f188f2c908a525b27a4f8e39ba21d45f5f1728bde8ebc0d1b8538ee9e6f27`
- Source schema snapshot: `decoomeDB.sql` at commit `8c8d96ddcbd074b4a081078ee34b64d04e25ef1b`
- Previous version preserved at `backup/decoome-before-v2-20261202`
- New work branch: `feature/decoome-bridge-v2`

The ZIP is delivered separately in this conversation. The default branch and the prior plugin source were not modified.

Static checks: PHP syntax check passed; ZIP integrity check passed.
Not performed: installation on the live WordPress site, authenticated GitHub schema fetch from the hosting environment, or live Decoome importer/API test.

Known limitations in this build: conditional-logic evaluation is not implemented yet; field validation currently covers required/max/min/numeric only; city selection currently accepts the official numeric city ID rather than providing the full province/city selector. Only documented importer fields are sent; social/chat/business-hours options are intentionally excluded until a supported API contract is available.
