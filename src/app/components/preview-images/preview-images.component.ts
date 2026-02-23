import {
  Component,
  EventEmitter,
  Input,
  OnChanges,
  OnInit,
  Output,
  SimpleChanges
} from '@angular/core';
@Component({
  selector: 'app-preview-images',
  templateUrl: './preview-images.component.html',
  styleUrls: ['./preview-images.component.scss']
}) export class PreviewImagesComponent implements OnInit, OnChanges {
  @Input() images: (File | string)[] = [];
  @Output() indexDelete = new EventEmitter < number > ();
  @Output() closePreview = new EventEmitter<void>();
  @Input() canEdit: boolean = false;
  indexer: number = 0;
  previewUrl: string = "";
  ngOnInit(): void {
    this.change();
  }
  ngOnChanges(changes: SimpleChanges): void {
    this.change();
  }
  nextImage() {
    if (this.images.length == 0) {
      this.indexer = 0;
      return;
    }
    if (this.indexer < this.images.length - 1) {
      this.indexer++;
    } else {
      this.indexer = 0;
    }
    this.change();
  }
  prevImage() {
    if (this.images.length == 0) {
      this.indexer = 0;
      return;
    }
    if (this.indexer > 0) {
      this.indexer--;
    } else {
      this.indexer = this.images.length - 1;
    }
    this.change();
  }
  change() {
    this.previewUrl = "";
    if (this.images?.length) {
      const current = this.images[this.indexer];
      if (current instanceof File) {
        const reader = new FileReader();
        reader.onload = (e: any) => {
          this.previewUrl = e.target.result;
        };
        reader.readAsDataURL(current);
      } else if (typeof current === 'string') {
        this.previewUrl = current;
      }
    }
    console.log(this.images)
  }
  deleteImage() {
    this.indexDelete.emit(this.indexer);

 
    if (this.indexer > 0) this.indexer--;
    this.change();
  }
  close(){
    this.closePreview.emit();
  }
}