<?php

namespace App\Models\Master;

use App\Models\CommonModal;


class ProjectImplementationModal extends CommonModal
{
    public function createTables()
    {
        $createdTables = [];
        try {
            // Check if the table process_grn_invoice_level exists
            if ($this->db->tableExists('process_grn_invoice_level')) {
                if (!$this->db->fieldExists('pg_sendDesign', 'process_grn_invoice_level')) {
                    $sql = "ALTER TABLE process_grn_invoice_level ADD COLUMN pg_sendDesign INT(11) DEFAULT NULL COMMENT 'Design sent Item Code'";
                    $this->db->query($sql);
                    $createdTables[] = 'pg_sendDesign inserted in process_grn_invoice_level';
                }
                if (!$this->db->fieldExists('pg_recDesign', 'process_grn_invoice_level')) {
                    $sql = "ALTER TABLE process_grn_invoice_level ADD COLUMN pg_recDesign INT(11) DEFAULT NULL COMMENT 'Design received Item Code'";
                    $this->db->query($sql);
                    $createdTables[] = 'pg_recDesign inserted in process_grn_invoice_level';
                }
                if (!$this->db->fieldExists('pg_stock_type', 'process_grn_invoice_level')) {
                    $sql = "ALTER TABLE process_grn_invoice_level ADD COLUMN pg_stock_type VARCHAR(2) DEFAULT NULL COMMENT 'Stock type of the item'";
                    $this->db->query($sql);
                    $createdTables[] = 'pg_stock_type inserted in process_grn_invoice_level';
                }
                if (!$this->db->fieldExists('pg_roll_lump', 'process_grn_invoice_level')) {
                    $sql = "ALTER TABLE process_grn_invoice_level ADD COLUMN pg_roll_lump VARCHAR(2) DEFAULT NULL COMMENT 'Roll or lump indicator'";
                    $this->db->query($sql);
                    $createdTables[] = 'pg_roll_lump inserted in process_grn_invoice_level';
                }
                if (!$this->db->fieldExists('pg_hsn', 'process_grn_invoice_level')) {
                    $sql = "ALTER TABLE process_grn_invoice_level ADD COLUMN pg_hsn INT(11) DEFAULT NULL COMMENT 'HSN code of the item'";
                    $this->db->query($sql);
                    $createdTables[] = 'pg_hsn inserted in process_grn_invoice_level';
                }
                if (!$this->db->fieldExists('pg_ref_doc', 'process_grn_invoice_level')) {
                    $sql = "ALTER TABLE process_grn_invoice_level ADD COLUMN pg_ref_doc VARCHAR(255) DEFAULT NULL COMMENT 'Reference document'";
                    $this->db->query($sql);
                    $createdTables[] = 'pg_ref_doc inserted in process_grn_invoice_level';
                }
                if (!$this->db->fieldExists('pg_ref_doc_date', 'process_grn_invoice_level')) {
                    $sql = "ALTER TABLE process_grn_invoice_level ADD COLUMN pg_ref_doc_date DATE DEFAULT NULL COMMENT 'Reference document date'";
                    $this->db->query($sql);
                    $createdTables[] = 'pg_ref_doc_date inserted in process_grn_invoice_level';
                }
            }

            // Phase 1: Fabric Article + Shade columns on mst_items
            // Later phases: Article→Shade pickers + render item_code; FKs stay item_id.
            $articleSchema = $this->ensureItemArticleColumns();
            if (!empty($articleSchema)) {
                $createdTables = array_merge($createdTables, $articleSchema);
            }

            $scanCartSchema = $this->ensureScanCartTables();
            if (!empty($scanCartSchema)) {
                $createdTables = array_merge($createdTables, $scanCartSchema);
            }

            $tradingSchema = $this->ensureTradingRollColumns();
            if (!empty($tradingSchema)) {
                $createdTables = array_merge($createdTables, $tradingSchema);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error creating tables: ' . $e->getMessage());
        }
        return $createdTables;
    }

    /**
     * Ichalkaranji trading: roll_qc_stage + helpful stock indexes.
     */
    public function ensureTradingRollColumns(): array
    {
        $stock = new \App\Models\StockModel();
        return $stock->ensureTradingSchema();
    }

    /**
     * Ensure Scan-to-Cart PI draft tables exist.
     */
    public function ensureScanCartTables(): array
    {
        $scanCart = new \App\Models\Transaction\ScanCartModal();
        return $scanCart->ensureScanCartSchema();
    }

    /**
     * Ensure mst_items has item_code / item_parent_id / item_manufacturer and backfill ST/{id}.
     * Safe to call repeatedly (idempotent).
     */
    public function ensureItemArticleColumns(): array
    {
        $created = [];
        if (!$this->db->tableExists('mst_items')) {
            return $created;
        }

        if (!$this->db->fieldExists('item_code', 'mst_items')) {
            $this->db->query("ALTER TABLE mst_items ADD COLUMN item_code VARCHAR(64) DEFAULT NULL COMMENT 'Article / Item Code' AFTER item_id");
            $created[] = 'item_code added to mst_items';
        }
        if (!$this->db->fieldExists('item_parent_id', 'mst_items')) {
            $this->db->query("ALTER TABLE mst_items ADD COLUMN item_parent_id INT(11) DEFAULT NULL COMMENT 'Parent article item_id for shade children' AFTER item_code");
            $created[] = 'item_parent_id added to mst_items';
        }
        if (!$this->db->fieldExists('item_manufacturer', 'mst_items')) {
            $this->db->query("ALTER TABLE mst_items ADD COLUMN item_manufacturer VARCHAR(255) DEFAULT NULL COMMENT 'Manufacturer' AFTER item_parent_id");
            $created[] = 'item_manufacturer added to mst_items';
        }

        // Backfill only when needed (avoid rewriting all rows on every Item Master load)
        $emptyCount = $this->db->table('mst_items')
            ->groupStart()
            ->where('item_code', null)
            ->orWhere('item_code', '')
            ->groupEnd()
            ->countAllResults();
        if ($emptyCount > 0) {
            $this->db->query("UPDATE mst_items SET item_code = CONCAT('ST/', item_id) WHERE item_code IS NULL OR item_code = ''");
            $created[] = 'mst_items.item_code backfilled as ST/{item_id} where empty (' . $emptyCount . ')';
        }

        // Parent colour → first shade child (idempotent); remap stock FKs off primary
        try {
            $master = new MasterModal();
            $migrate = $master->migrateParentBaseColorsToShades();
            if (!empty($migrate['created'])) {
                $created[] = 'base colour shades created: ' . (int) $migrate['created'];
            }
            if (!empty($migrate['remapped'])) {
                $created[] = 'stock/txn mat_ids remapped to base shade: ' . (int) $migrate['remapped'];
            }
        } catch (\Throwable $e) {
            log_message('error', 'migrateParentBaseColorsToShades: ' . $e->getMessage());
        }

        return $created;
    }
}
