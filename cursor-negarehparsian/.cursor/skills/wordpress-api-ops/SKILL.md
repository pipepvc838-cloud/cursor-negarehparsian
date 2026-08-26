---
name: wordpress-api-ops
description: Safely inspect and operate the WordPress REST API with read-first behavior, scoped authentication, minimal mutations, validation, and production safeguards.
---

# WordPress API Ops

## Load once

Read this file **once per task**; do not re-read.

## Use For

REST endpoint inspection, authenticated reads/testing, controlled content/metadata operations, integration debugging, Postman workflows, and automation.

## Default

Read-only first:

Discover endpoint → GET current state → confirm schema/permissions → propose mutation → write only when required → GET and verify.

## Authentication

Application Passwords/secrets stay outside source/logs/output. Authentication does not replace authorization.

## Requests

- confirm route/method/required parameters
- use narrow filters and `_fields`
- respect pagination/headers
- avoid unnecessary full collections

## Writes

For POST/PUT/PATCH/DELETE:
1. confirm environment/resource
2. read current state
3. validate minimal payload
4. execute once
5. read back
6. verify rendered/public result when relevant

Production writes require explicit approval. Once approved for the current task, target, and mutation scope, related writes and verification reads do not require repeated approval unless scope/risk changes.

Preserve unrelated fields, language relationships, status/slug/taxonomy, and Rank Math ownership.

Deletes/bulk operations are high-risk.

## WPML / SEO

Identify target language and preserve translation relationships.

Do not mutate Rank Math canonical/robots/schema unless explicitly required, officially exposed, and verified.

## Automation

Use stable identifiers, search-before-create, bounded batches, and stop on unexpected responses. Do not blindly retry uncertain writes.

## Core Rule

Read first, write narrowly, protect credentials, and verify WordPress state rather than trusting a 2xx alone.
