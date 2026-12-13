# Performance benchmarks

This directory holds the PHPBench suite for the `Str2Name` formatters and converters. Run `composer benchmark` to measure the working tree, or `composer benchmark-compare` to measure 2 checkouts against each other, as [Comparison](#comparison) describes.

## What is measured

The suite has 4 benchmark classes, and each method they time is a subject:

- `GenericFormatterBenchmark` measures the generic formatters (`lower`, `upper`, `snake`, `camel`, `pascal`, `kebab`, `train`, `flat`, `cobol`) on 1 mixed-case, accented input.
- `NamedFormatterBenchmark` measures the named formatters `machine`, `constant`, `cssClass`, `cssId`, `phpClass`, `phpMethod`, `domain`, `httpHeader` and `abbreviation`. All of them except `domain` and `abbreviation` run the strict step, transliteration and character stripping, before a generic formatter. Those strict formatters are the heaviest paths in the class.
- `ConverterBenchmark` measures the converters `camel2snake`, `camel2kebab`, `snake2camel`, `kebab2pascal` and `cobol2pascal`. `camel2snake` and `camel2kebab` run `mbAddSeparatorBeforeUpperCaseChar`, a hot path the formatters never take.
- `ScalingBenchmark` measures how `camel`, `pascal`, `train` and `machine` scale on inputs of about 30, 100 and 300 words. A formatter whose cost grows faster than its input shows a jump at the largest size. The largest size stays small enough that a quadratic implementation still finishes.

## Cost in context

These formatters run on identifiers such as field labels, machine names and CSS classes. A realistic input is a handful of words, and a realistic cost is a few microseconds. A page that aims for a 200 ms response has 200,000 μs to spend, so formatting a label takes about 0.001% of it. `ScalingBenchmark` uses longer inputs than identifiers ever have, to expose an algorithmic regression.

## Interpret the results

The suite's value is the comparison. Measure a change against the revision it branched from, and watch `ScalingBenchmark` for a subject whose cost grows faster than its input.

Absolute times depend on the environment, and each CI run lands on a different shared runner. Use the numbers to spot large shifts, and compare percentages only between 2 runs on 1 host.

## Comparison

There's no committed baseline, so a comparison measures both revisions on the machine it runs on. The spread between 2 GitHub runners reaches several times the change these subjects are meant to detect, so a baseline measured on another host carries no signal.

On a pull request, `.github/workflows/benchmark-php.yml` checks out the base and head revisions into `base/` and `head/`. It installs 1 toolchain, shares it between them and hands both to `.github/scripts/benchmark-compare.sh`. The run fails when any subject gets slower by more than 15%. On a push to `main`, the same script measures the merged revision alone and replaces the table on the "Performance benchmarks" issue.

To run the same comparison locally, follow the checkout commands in [`CONTRIBUTING.md`](../CONTRIBUTING.md#benchmarking).
