<?php

declare(strict_types=1);

namespace SimonSchaufi\ComposerJsonManipulator;

use SimonSchaufi\ComposerJsonManipulator\Helpers\JsonCleaner;
use SimonSchaufi\ComposerJsonManipulator\Helpers\JsonInliner;
use SimonSchaufi\ComposerJsonManipulator\Helpers\PackageSorter;
use SimonSchaufi\ComposerJsonManipulator\Helpers\PropertySorter;
use SimonSchaufi\ComposerJsonManipulator\Helpers\Section;

class ComposerJson
{
    /**
     * @var string
     */
    private const CLASSMAP_KEY = 'classmap';

    /**
     * @var string
     */
    private const PHP = 'php';

    private ?string $name = null;

    private ?string $description = null;

    /**
     * @var string|string[]|null
     */
    private array|string|null $license = null;

    private ?string $type = null;

    private string|bool|null $abandoned = null;

    private ?string $version = null;

    /**
     * @var string[]
     */
    private array $keywords = [];

    /**
     * @var array<string, mixed>
     */
    private array $authors = [];

    private ?string $homepage = null;

    /**
     * @var array<string, mixed>
     */
    private array $support = [];

    /**
     * @var array<string, mixed>
     */
    private array $funding = [];

    /**
     * @var array<string, string>
     */
    private array $require = [];

    /**
     * @var array<string, string>
     */
    private array $requireDev = [];

    /**
     * @var array<string, string>
     */
    private array $replace = [];

    /**
     * @var array<string, string>
     */
    private array $conflicts = [];

    /**
     * @var array<string, string>
     */
    private array $provide = [];

    /**
     * @var array<string, string>
     */
    private array $suggest = [];

    /**
     * @var array<mixed, mixed>
     */
    private array $repositories = [];

    private ?string $minimumStability = null;

    private ?bool $preferStable = null;

    /**
     * @var array<string, mixed>
     */
    private array $autoload = [];

    /**
     * @var array<string, mixed>
     */
    private array $autoloadDev = [];

    /**
     * @var string|array<int, string>
     */
    private string|array $bin = [];

    /**
     * @var array<string, mixed>
     */
    private array $config = [];

    /**
     * @var array<string, mixed>
     */
    private array $extra = [];

    /**
     * @var array<string, string|string[]>
     */
    private array $scripts = [];

    /**
     * @var array<string, string>
     */
    private array $scriptsDescriptions = [];

    /**
     * @var string[]
     */
    private array $existingKeys = [];

    private readonly JsonCleaner $jsonCleaner;

    private readonly JsonInliner $jsonInliner;

    private readonly PackageSorter $packageSorter;

    private readonly PropertySorter $propertySorter;

    public function __construct()
    {
        $this->jsonInliner = new JsonInliner();
        $this->jsonCleaner = new JsonCleaner();
        $this->packageSorter = new PackageSorter();
        $this->propertySorter = new PropertySorter();
    }

    public static function fromString(string $jsonString): self
    {
        $jsonArray = json_decode($jsonString, true, 512, JSON_THROW_ON_ERROR);
        return static::fromArray($jsonArray);
    }

    public static function fromFile(string $filePath): self
    {
        $jsonArray = static::load($filePath);

        return static::fromArray($jsonArray);
    }

    public static function blank(): self
    {
        return new self();
    }

    /**
     * @param array<string, mixed> $jsonArray
     */
    public static function fromArray(array $jsonArray): self
    {
        $composerJson = new self();

        if (isset($jsonArray[Section::NAME])) {
            $composerJson->setName($jsonArray[Section::NAME]);
        }
        if (isset($jsonArray[Section::DESCRIPTION])) {
            $composerJson->setDescription($jsonArray[Section::DESCRIPTION]);
        }
        if (isset($jsonArray[Section::LICENSE])) {
            $composerJson->setLicense($jsonArray[Section::LICENSE]);
        }
        if (isset($jsonArray[Section::TYPE])) {
            $composerJson->setType($jsonArray[Section::TYPE]);
        }
        if (isset($jsonArray[Section::ABANDONED])) {
            $composerJson->setAbandoned($jsonArray[Section::ABANDONED]);
        }
        if (isset($jsonArray[Section::VERSION])) {
            $composerJson->setVersion($jsonArray[Section::VERSION]);
        }
        if (isset($jsonArray[Section::KEYWORDS])) {
            $composerJson->setKeywords($jsonArray[Section::KEYWORDS]);
        }
        if (isset($jsonArray[Section::AUTHORS])) {
            $composerJson->setAuthors($jsonArray[Section::AUTHORS]);
        }
        if (isset($jsonArray[Section::HOMEPAGE])) {
            $composerJson->setHomepage($jsonArray[Section::HOMEPAGE]);
        }
        if (isset($jsonArray[Section::SUPPORT])) {
            $composerJson->setSupport($jsonArray[Section::SUPPORT]);
        }
        if (isset($jsonArray[Section::REQUIRE])) {
            $composerJson->setRequire($jsonArray[Section::REQUIRE]);
        }
        if (isset($jsonArray[Section::REQUIRE_DEV])) {
            $composerJson->setRequireDev($jsonArray[Section::REQUIRE_DEV]);
        }
        if (isset($jsonArray[Section::REPLACE])) {
            $composerJson->setReplace($jsonArray[Section::REPLACE]);
        }
        if (isset($jsonArray[Section::CONFLICT])) {
            $composerJson->setConflicts($jsonArray[Section::CONFLICT]);
        }
        if (isset($jsonArray[Section::PROVIDE])) {
            $composerJson->setProvide($jsonArray[Section::PROVIDE]);
        }
        if (isset($jsonArray[Section::SUGGEST])) {
            $composerJson->setSuggest($jsonArray[Section::SUGGEST]);
        }
        if (isset($jsonArray[Section::REPOSITORIES])) {
            $composerJson->setRepositories($jsonArray[Section::REPOSITORIES]);
        }
        if (isset($jsonArray[Section::MINIMUM_STABILITY])) {
            $composerJson->setMinimumStability($jsonArray[Section::MINIMUM_STABILITY]);
        }
        if (isset($jsonArray[Section::PREFER_STABLE])) {
            $composerJson->setPreferStable($jsonArray[Section::PREFER_STABLE]);
        }
        if (isset($jsonArray[Section::AUTOLOAD])) {
            $composerJson->setAutoload($jsonArray[Section::AUTOLOAD]);
        }
        if (isset($jsonArray[Section::AUTOLOAD_DEV])) {
            $composerJson->setAutoloadDev($jsonArray[Section::AUTOLOAD_DEV]);
        }
        if (isset($jsonArray[Section::BIN])) {
            $composerJson->setBin($jsonArray[Section::BIN]);
        }
        if (isset($jsonArray[Section::CONFIG])) {
            $composerJson->setConfig($jsonArray[Section::CONFIG]);
        }
        if (isset($jsonArray[Section::EXTRA])) {
            $composerJson->setExtra($jsonArray[Section::EXTRA]);
        }
        if (isset($jsonArray[Section::SCRIPTS])) {
            $composerJson->setScripts($jsonArray[Section::SCRIPTS]);
        }
        if (isset($jsonArray[Section::SCRIPTS_DESCRIPTIONS])) {
            $composerJson->setScriptsDescriptions($jsonArray[Section::SCRIPTS_DESCRIPTIONS]);
        }

        $composerJson->setExistingKeys(array_keys($jsonArray));

        return $composerJson;
    }

    /**
     * @return array<string, mixed>
     */
    public static function load(string $filePath): array
    {
        $fileContent = file_get_contents($filePath);
        return json_decode((string) $fileContent, true, 512, JSON_THROW_ON_ERROR);
    }

    public function save(string $filePath): self
    {
        $jsonString = $this->toJsonString($this->getJsonArray());
        file_put_contents($filePath, $jsonString);
        return $this;
    }

    /**
     * @param array<string, mixed> $json
     */
    public function toJsonString(array $json): string
    {
        // Empty arrays may lead to bad encoding since we can't be sure whether they need to be arrays or objects.
        $json = $this->jsonCleaner->removeEmptyKeysFromJsonArray($json);
        $jsonContent = json_encode($json, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);

        return $this->jsonInliner->inlineSections($jsonContent);
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string|string[]|null $license
     */
    public function setLicense(string|array|null $license): self
    {
        $this->license = $license;
        return $this;
    }

    /**
     * @return string|string[]|null
     */
    public function getLicense(): string|array|null
    {
        return $this->license;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    /**
     * @api
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    public function setAbandoned(string|bool|null $abandoned): self
    {
        $this->abandoned = $abandoned;
        return $this;
    }

    public function getAbandoned(): string|bool|null
    {
        return $this->abandoned;
    }

    public function getVersion(): ?string
    {
        return $this->version;
    }

    public function setVersion(string $version): self
    {
        $this->version = $version;
        return $this;
    }

    /**
     * @param string[] $keywords
     */
    public function setKeywords(array $keywords): self
    {
        $this->keywords = $keywords;
        return $this;
    }

    /**
     * @return string[]
     */
    public function getKeywords(): array
    {
        return $this->keywords;
    }

    /**
     * @param mixed[] $authors
     */
    public function setAuthors(array $authors): self
    {
        $this->authors = $authors;
        return $this;
    }

    /**
     * @return mixed[]
     */
    public function getAuthors(): array
    {
        return $this->authors;
    }

    public function setHomepage(string $homepage): self
    {
        $this->homepage = $homepage;
        return $this;
    }

    public function getHomepage(): ?string
    {
        return $this->homepage;
    }

    /**
     * @param mixed[] $support
     */
    public function setSupport(array $support): self
    {
        $this->support = $support;
        return $this;
    }

    /**
     * @return mixed[]
     */
    public function getSupport(): array
    {
        return $this->support;
    }

    /**
     * @param mixed[] $funding
     */
    public function setFunding(array $funding): void
    {
        $this->funding = $funding;
    }

    /**
     * @return mixed[]
     */
    public function getFunding(): array
    {
        return $this->funding;
    }

    /**
     * @param array<string, string> $require
     */
    public function setRequire(array $require): self
    {
        $this->require = $this->sortPackagesIfNeeded($require);
        return $this;
    }

    /**
     * @return string[]
     */
    public function getRequire(): array
    {
        return $this->require;
    }

    public function hasRequiredPackage(string $packageName): bool
    {
        return isset($this->require[$packageName]);
    }

    public function addRequiredPackage(string $packageName, string $version): self
    {
        if (! $this->hasPackage($packageName)) {
            $this->require[$packageName] = $version;
            $this->require = $this->sortPackagesIfNeeded($this->require);
            $this->existingKeys[] = 'require';
        }
        return $this;
    }

    /**
     * @return string[]
     */
    public function getRequirePackageNames(): array
    {
        return array_keys($this->require);
    }

    public function getRequirePhpVersion(): ?string
    {
        return $this->require[self::PHP] ?? null;
    }

    /**
     * @param array<string, string> $requireDev
     */
    public function setRequireDev(array $requireDev): self
    {
        $this->requireDev = $this->sortPackagesIfNeeded($requireDev);
        return $this;
    }

    /**
     * @return array<string, string>
     */
    public function getRequireDev(): array
    {
        return $this->requireDev;
    }

    public function hasRequiredDevPackage(string $packageName): bool
    {
        return isset($this->requireDev[$packageName]);
    }

    public function addRequiredDevPackage(string $packageName, string $version): self
    {
        if (! $this->hasPackage($packageName)) {
            $this->requireDev[$packageName] = $version;
            $this->requireDev = $this->sortPackagesIfNeeded($this->requireDev);
            $this->existingKeys[] = 'require-dev';
        }
        return $this;
    }

    /**
     * @param array<string, string> $replace
     */
    public function setReplace(array $replace): self
    {
        ksort($replace);

        $this->replace = $replace;
        return $this;
    }

    /**
     * @return array<string, string>
     */
    public function getReplace(): array
    {
        return $this->replace;
    }

    public function isReplacePackageSet(string $packageName): bool
    {
        return isset($this->replace[$packageName]);
    }

    public function setReplacePackage(string $packageName, string $version): self
    {
        $this->replace[$packageName] = $version;
        return $this;
    }

    /**
     * @param array<string, string> $conflicts
     */
    public function setConflicts(array $conflicts): self
    {
        $this->conflicts = $conflicts;
        return $this;
    }

    /**
     * @return array<string, string>
     */
    public function getConflicts(): array
    {
        return $this->conflicts;
    }

    /**
     * @return array<string, string>
     */
    public function getProvide(): array
    {
        return $this->provide;
    }

    public function isProvidePackageSet(string $packageName): bool
    {
        return isset($this->provide[$packageName]);
    }

    /**
     * @param array<string, string> $provide
     */
    public function setProvide(array $provide): self
    {
        ksort($provide);

        $this->provide = $provide;
        return $this;
    }

    public function setProvidePackage(string $packageName, string $version): self
    {
        $this->provide[$packageName] = $version;
        return $this;
    }

    /**
     * @param array<string, string> $suggest
     */
    public function setSuggest(array $suggest): self
    {
        $this->suggest = $suggest;
        return $this;
    }

    /**
     * @return array<string, string>
     */
    public function getSuggest(): array
    {
        return $this->suggest;
    }

    /**
     * @param array<int, mixed> $repositories
     */
    public function setRepositories(array $repositories): self
    {
        $this->repositories = $repositories;
        return $this;
    }

    /**
     * @return array<mixed, mixed>
     */
    public function getRepositories(): array
    {
        return $this->repositories;
    }

    public function setMinimumStability(string $minimumStability): self
    {
        $this->minimumStability = $minimumStability;
        return $this;
    }

    public function removeMinimumStability(): self
    {
        $this->minimumStability = null;
        return $this;
    }

    public function getMinimumStability(): ?string
    {
        return $this->minimumStability;
    }

    public function setPreferStable(bool $preferStable): self
    {
        $this->preferStable = $preferStable;
        return $this;
    }

    public function getPreferStable(): ?bool
    {
        return $this->preferStable;
    }

    public function removePreferStable(): self
    {
        $this->preferStable = null;
        return $this;
    }

    /**
     * @param mixed[] $autoload
     */
    public function setAutoload(array $autoload): self
    {
        $this->autoload = $autoload;
        return $this;
    }

    /**
     * @return mixed[]
     */
    public function getAutoload(): array
    {
        return $this->autoload;
    }

    /**
     * @param mixed[] $autoloadDev
     */
    public function setAutoloadDev(array $autoloadDev): self
    {
        $this->autoloadDev = $autoloadDev;
        return $this;
    }

    /**
     * @return mixed[]
     */
    public function getAutoloadDev(): array
    {
        return $this->autoloadDev;
    }

    /**
     * @param string|array<int, string> $bin
     */
    public function setBin(string|array $bin): self
    {
        $this->bin = $bin;
        return $this;
    }

    /**
     * @return string|array<int, string>
     */
    public function getBin(): string|array
    {
        return $this->bin;
    }

    /**
     * @param mixed[] $config
     */
    public function setConfig(array $config): self
    {
        $this->config = $config;
        return $this;
    }

    /**
     * @return mixed[]
     */
    public function getConfig(): array
    {
        return $this->config;
    }

    /**
     * @param mixed[] $extra
     */
    public function setExtra(array $extra): self
    {
        $this->extra = $extra;
        return $this;
    }

    /**
     * @return mixed[]
     */
    public function getExtra(): array
    {
        return $this->extra;
    }

    /**
     * @param array<string, string|string[]> $scripts
     */
    public function setScripts(array $scripts): self
    {
        $this->scripts = $scripts;
        return $this;
    }

    /**
     * @return array<string, string|string[]>
     */
    public function getScripts(): array
    {
        return $this->scripts;
    }

    /**
     * @param array<string, string> $scriptsDescriptions
     */
    public function setScriptsDescriptions(array $scriptsDescriptions): self
    {
        $this->scriptsDescriptions = $scriptsDescriptions;
        return $this;
    }

    /**
     * @return array<string, string>
     */
    public function getScriptsDescriptions(): array
    {
        return $this->scriptsDescriptions;
    }

    /**
     * @param string[] $existingKeys
     */
    public function setExistingKeys(array $existingKeys): self
    {
        $this->existingKeys = $existingKeys;
        return $this;
    }

    /**
     * @return string[]
     */
    public function getExistingKeys(): array
    {
        return $this->existingKeys;
    }

    /**
     * @return string[]
     */
    public function getAbsoluteAutoloadDirectories(): array
    {
        $autoloadDirectories = $this->getAutoloadDirectories();

        $absoluteAutoloadDirectories = [];

        foreach ($autoloadDirectories as $autoloadDirectory) {
            if (is_file($autoloadDirectory)) {
                // skip files
                continue;
            }

            $absoluteAutoloadDirectories[] = $this->resolveExistingAutoloadDirectory($autoloadDirectory);
        }

        return $absoluteAutoloadDirectories;
    }

    public function getVendorName(): ?string
    {
        if ($this->name === null) {
            return null;
        }

        [$vendor] = explode('/', $this->name);
        return $vendor;
    }

    public function getShortName(): ?string
    {
        if ($this->name === null) {
            return null;
        }

        return $this->stringPartAfter($this->name);
    }

    /**
     * @return array<string, mixed>
     */
    public function getJsonArray(): array
    {
        $allProperties = [
            Section::NAME => $this->name,
            Section::DESCRIPTION => $this->description,
            Section::LICENSE => $this->license,
            Section::TYPE => $this->type,
            Section::VERSION => $this->version,
            Section::KEYWORDS => $this->keywords,
            Section::AUTHORS => $this->authors,
            Section::HOMEPAGE => $this->homepage,
            Section::REQUIRE => $this->require,
            Section::REQUIRE_DEV => $this->requireDev,
            Section::REPLACE => $this->replace,
            Section::CONFLICT => $this->conflicts,
            Section::PROVIDE => $this->provide,
            Section::SUGGEST => $this->suggest,
            Section::REPOSITORIES => $this->repositories,
            Section::MINIMUM_STABILITY => $this->minimumStability,
            Section::PREFER_STABLE => $this->preferStable,
            Section::AUTOLOAD => $this->autoload,
            Section::AUTOLOAD_DEV => $this->autoloadDev,
            Section::BIN => $this->bin,
            Section::CONFIG => $this->config,
            Section::EXTRA => $this->extra,
            Section::SCRIPTS => $this->scripts,
            Section::SCRIPTS_DESCRIPTIONS => $this->scriptsDescriptions,
        ];

        if ($this->existingKeys !== []) {
            $allProperties = array_intersect_key($allProperties, array_flip($this->existingKeys));
        }

        return $this->propertySorter->sortProperties($allProperties);
    }

    public function hasPackage(string $packageName): bool
    {
        if ($this->hasRequiredPackage($packageName)) {
            return true;
        }

        return $this->hasRequiredDevPackage($packageName);
    }

    public function changePackageVersion(string $packageName, string $version): self
    {
        if ($this->hasRequiredPackage($packageName)) {
            $this->require[$packageName] = $version;
        }

        if ($this->hasRequiredDevPackage($packageName)) {
            $this->requireDev[$packageName] = $version;
        }
        return $this;
    }

    public function movePackageToRequire(string $packageName): self
    {
        if (! $this->hasRequiredDevPackage($packageName)) {
            return $this;
        }

        $version = $this->requireDev[$packageName];
        $this->removePackage($packageName);
        $this->addRequiredPackage($packageName, $version);
        return $this;
    }

    public function movePackageToRequireDev(string $packageName): self
    {
        if (! $this->hasRequiredPackage($packageName)) {
            return $this;
        }

        $version = $this->require[$packageName];
        $this->removePackage($packageName);
        $this->addRequiredDevPackage($packageName, $version);
        return $this;
    }

    public function removePackage(string $packageName): self
    {
        unset($this->require[$packageName], $this->requireDev[$packageName]);
        return $this;
    }

    public function replacePackage(string $oldPackageName, string $newPackageName, string $targetVersion): self
    {
        if ($this->hasRequiredPackage($oldPackageName)) {
            unset($this->require[$oldPackageName]);
            $this->addRequiredPackage($newPackageName, $targetVersion);
        }

        if ($this->hasRequiredDevPackage($oldPackageName)) {
            unset($this->requireDev[$oldPackageName]);
            $this->addRequiredDevPackage($newPackageName, $targetVersion);
        }
        return $this;
    }

    /**
     * @return string[]
     */
    public function getPsr4AndClassmapDirectories(): array
    {
        $psr4Directories = array_values($this->autoload['psr-4'] ?? []);
        $classmapDirectories = $this->autoload['classmap'] ?? [];

        return array_merge($psr4Directories, $classmapDirectories);
    }

    /**
     * @return string[]
     */
    public function getAllClassMaps(): array
    {
        $autoloadClassMaps = $this->autoload[self::CLASSMAP_KEY] ?? [];
        $autoloadDevClassMaps = $this->autoloadDev[self::CLASSMAP_KEY] ?? [];

        return array_merge($autoloadClassMaps, $autoloadDevClassMaps);
    }

    /**
     * @return string[]
     */
    public function getAutoloadDirectories(): array
    {
        $autoloadDirectories = array_merge(
            $this->getPsr4AndClassmapDirectories(),
            $this->getPsr4AndClassmapDevDirectories()
        );

        return $this->flattenArray($autoloadDirectories);
    }

    /**
     * @return string[]
     */
    public function getPsr4AndClassmapDevDirectories(): array
    {
        $psr4Directories = array_values($this->autoloadDev['psr-4'] ?? []);
        $classmapDirectories = $this->autoloadDev['classmap'] ?? [];

        return array_merge($psr4Directories, $classmapDirectories);
    }

    /**
     * @return string[]
     */
    public function getDuplicatedRequirePackages(): array
    {
        return array_intersect($this->require, $this->requireDev);
    }

    private function resolveExistingAutoloadDirectory(string $autoloadDirectory, ?string $basePath = null): string
    {

        $filePathCandidates = [
            ($basePath ?? getcwd()) . DIRECTORY_SEPARATOR . $autoloadDirectory,
            // mostly tests
            getcwd() . DIRECTORY_SEPARATOR . $autoloadDirectory,
        ];

        foreach ($filePathCandidates as $filePathCandidate) {
            if (file_exists($filePathCandidate)) {
                return $filePathCandidate;
            }
        }

        return $autoloadDirectory;
    }

    /**
     * @param array<string, string> $packages
     * @return array<string, string>
     */
    private function sortPackagesIfNeeded(array $packages): array
    {
        $sortPackages = $this->config['sort-packages'] ?? false;
        if ($sortPackages) {
            return $this->packageSorter->sortPackages($packages);
        }

        return $packages;
    }

    private function stringPartAfter(string $s): string
    {
        if (($pos = strpos($s, '/')) !== false) {
            return substr($s, $pos + 1);
        }

        return '';
    }

    /**
     * @param array<mixed, mixed> $a
     * @return array<int, mixed>
     */
    private function flattenArray(array $a): array
    {
        $result = [];
        foreach ($a as $element) {
            if (is_array($element)) {
                $result = [...$result, ...$this->flattenArray($element)];
            } else {
                $result[] = $element;
            }
        }
        return $result;
    }
}
